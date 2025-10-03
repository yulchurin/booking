<?php

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifications', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('type');
            $table->string('operation');
            $table->foreignIdFor(User::class);
            $table->boolean('used')->default(false);
            $table->timestamp('expires_at');
        });
    }
};
