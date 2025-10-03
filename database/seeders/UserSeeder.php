<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $secret = Str::random(30);
        $user1 = User::query()->create([
            'name' => 'Динис',
            'nickname' => 'Den',
            'phone' => null,
            'email' => null,
            'password' => null,
            'telegram_id' => 780162929,
            'tg_photo_url' => '/img/ava-1.jpg',
            'timezone' => 'Asia/Yekaterinburg',
            'secret' => $secret,
            'link' => 'testing1',
        ]);

        $secret = Str::random(30);

        $user2 = User::query()->create([
            'name' => 'Тайфур',
            'nickname' => 'Taifur',
            'phone' => null,
            'email' => null,
            'password' => null,
            'telegram_id' => 443982686,
            'tg_photo_url' => '/img/ava-2.jpg',
            'timezone' => 'Asia/Yekaterinburg',
            'secret' => $secret,
            'link' => 'testing2',
        ]);

        $secret = Str::random(30);

        $user3 = User::query()->create([
            'name' => 'Support',
            'nickname' => 'tech support',
            'phone' => null,
            'email' => null,
            'password' => null,
            'tg_photo_url' => '/img/ava-3.jpg',
            'telegram_id' => 7238238587,
            'timezone' => 'Asia/Yekaterinburg',
            'secret' => $secret,
            'link' => hash('adler32', "{7238238587}-{$secret}"),
        ]);

        $user1->followings()->attach($user2->id);
        $user1->followings()->attach($user3->id);

        $user2->followings()->attach($user1->id);
        $user2->followings()->attach($user3->id);
    }
}
