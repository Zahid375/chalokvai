<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bonus_rules', function (Blueprint $table) {
            if (!Schema::hasColumn('bonus_rules', 'activated_at')) {
                $table->timestamp('activated_at')->nullable()->after('expires_at')->index();
            }
        });
    }

    public function down()
    {
        Schema::table('bonus_rules', function (Blueprint $table) {
            if (Schema::hasColumn('bonus_rules', 'activated_at')) {
                $table->dropColumn('activated_at');
            }
        });
    }
};


