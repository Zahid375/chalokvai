<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('states')) {
            Schema::create('states', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('country_id');
                $table->string('name');
                $table->string('state_code', 16)->nullable();
                $table->timestamps();

                $table->foreign('country_id')
                    ->references('id')
                    ->on('countries')
                    ->onDelete('cascade');

                $table->index(['country_id', 'name']);
            });
        }

        $path = database_path('data/states.json');

        if (! file_exists($path)) {
            return;
        }

        $json = json_decode(file_get_contents($path), true);

        if (! is_array($json)) {
            return;
        }

        $rows = [];

        foreach ($json as $entry) {
            if (($entry['type'] ?? null) === 'table'
                && ($entry['name'] ?? null) === 'tbl_states'
                && isset($entry['data']) && is_array($entry['data'])) {
                $rows = $entry['data'];
                break;
            }
        }

        if (! $rows) {
            return;
        }

        $now = now();
        $insert = [];

        foreach ($rows as $row) {
            $insert[] = [
                'id' => (int) $row['id'],
                'country_id' => (int) ($row['countryId'] ?? 0),
                'name' => $row['name'],
                'state_code' => $row['stateCode'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($insert) {
            DB::table('states')->insert($insert);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('states');
    }
};


