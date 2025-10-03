<?php

use App\Models\Appointment;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Appointment::class);
            $table->string('status');
            $table->unsignedBigInteger('price')->nullable();
            $table->unsignedBigInteger('updated_by');
            $table->jsonb('snapshot')->nullable();
            $table->timestamps();
        });
    }
};
