<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'cities',
            function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('address');
                $table->uuid('fias_id')->unique();
                $table->magellanGeometry('location')->nullable();
                $table->string('timezone')->nullable();
                $table->integer('rank')->nullable();
                $table->timestamps();
            }
        );
    }
};
