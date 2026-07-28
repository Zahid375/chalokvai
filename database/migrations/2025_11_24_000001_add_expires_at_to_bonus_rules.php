<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bonus_rules', function (Blueprint $table) {
            if (!Schema::hasColumn('bonus_rules', 'expires_at')) {
                $table->timestamp('expires_at')->nullable()->after('meta')->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bonus_rules', function (Blueprint $table) {
            if (Schema::hasColumn('bonus_rules', 'expires_at')) {
                $table->dropColumn('expires_at');
            }
        });
    }
};


