<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('push_tokens')) {
            Schema::create('push_tokens', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                // token can be long (web-push subscription JSON). Store as text and maintain a hash for uniqueness/indexing.
                $table->text('token');
                $table->string('token_hash', 128)->nullable()->unique();
                $table->string('platform')->nullable()->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamp('last_seen_at')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        } else {
            // Table exists (possible from a previous partial run). Ensure token_hash column exists.
            if (!Schema::hasColumn('push_tokens', 'token_hash')) {
                Schema::table('push_tokens', function (Blueprint $table) {
                    $table->string('token_hash', 128)->nullable()->unique()->after('token');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('push_tokens');
    }
};

