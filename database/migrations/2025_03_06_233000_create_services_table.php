<?php

use App\Models\City;
use App\Models\User;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('price')->nullable();
            $table->unsignedInteger('duration');
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(ServiceCategory::class);
            $table->foreignIdFor(City::class);

            $table->string('address')->nullable();
            $table->magellanGeometry('location')->nullable();
            $table->string('timezone')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }
};
