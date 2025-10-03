<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubscriptionsTable extends Migration
{
    public function up()
    {
        Schema::create(
            'subscriptions',
            function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('follower_id'); // Тот, кто подписывается
                $table->unsignedBigInteger('following_id'); // Тот, на кого подписываются
                $table->timestamps();

                // Внешние ключи
                $table->foreign('follower_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('following_id')->references('id')->on('users')->onDelete('cascade');

                // Уникальный индекс, чтобы избежать дублирования подписок
                $table->unique(['follower_id', 'following_id']);
            }
        );
    }

    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
}
