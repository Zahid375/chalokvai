<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('bonus_credit_failures')) {
            Schema::create('bonus_credit_failures', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('driver_id')->nullable()->index();
                $table->unsignedBigInteger('bonus_rule_id')->nullable()->index();
                $table->unsignedInteger('attempts')->default(0);
                $table->text('error_message')->nullable();
                $table->text('last_error')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('bonus_credit_failures', function (Blueprint $table) {
                if (!Schema::hasColumn('bonus_credit_failures', 'attempts')) {
                    $table->unsignedInteger('attempts')->default(0)->after('bonus_rule_id');
                }
                if (!Schema::hasColumn('bonus_credit_failures', 'last_error')) {
                    $table->text('last_error')->nullable()->after('error_message');
                }
            });
        }
    }

    public function down()
    {
        Schema::table('bonus_credit_failures', function (Blueprint $table) {
            $table->dropColumn(['attempts', 'last_error']);
        });
    }
};


