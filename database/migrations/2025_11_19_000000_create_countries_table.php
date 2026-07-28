<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('countries')) {
            Schema::create('countries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone_code', 32)->nullable();
                $table->string('emoji_u', 64)->nullable();
                $table->string('native')->nullable();
                $table->timestamps();

                $table->unique('name');
            });
        }

        $path = database_path('data/countries.json');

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
                && ($entry['name'] ?? null) === 'tbl_countries'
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
                'name' => $row['name'],
                'phone_code' => $row['phoneCode'] ?? null,
                'emoji_u' => $row['emojiU'] ?? null,
                'native' => $row['native'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($insert) {
            DB::table('countries')->insert($insert);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};


