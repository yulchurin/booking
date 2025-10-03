<?php

/** @noinspection DuplicatedCode */

use App\Models\City;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->unique()->nullable();
            $table->string('nickname')->unique()->nullable();

            // TELEGRAM STUFF
            $table->bigInteger('telegram_id')->unique()->nullable();
            $table->string('tg_first_name')->nullable();
            $table->boolean('tg_added_to_attachment_menu')->nullable();
            $table->boolean('tg_allows_write_to_pm')->nullable();
            $table->boolean('tg_is_bot')->nullable();
            $table->boolean('tg_is_premium')->nullable();
            $table->string('tg_language_code')->nullable();
            $table->string('tg_last_name')->nullable();
            $table->string('tg_photo_url')->nullable();
            $table->string('tg_username')->nullable();
            // END TELEGRAM STUFF

            $table->foreignIdFor(City::class)->nullable();
            $table->string('timezone')->nullable();

            $table->boolean('agreement_accepted')->default(false);
            $table->boolean('opt_in')->default(false);

            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->magellanGeometry('location')->nullable();

            $table->string('secret');
            $table->string('link')->nullable()->unique();
            $table->string('hash')->default('');
            $table->timestamps();
            $table->softDeletes();
        });

        // handle if auth outside of telegram
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // sanctum stuff
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }
};
