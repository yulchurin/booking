<?php

/** @noinspection DuplicatedCode */

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Clickbar\Magellan\Data\Geometries\Point;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $den = Point::makeGeodetic(54.651105, 56.220766);
        $denAddress = 'Респ Башкортостан, Уфимский р-н, деревня Шамонино, ул Радужная, д 10"';
        $tai = Point::makeGeodetic(54.692016, 56.276812);
        $taiAddress = 'Респ Башкортостан, Уфимский р-н, деревня Крючевка, ул Мусы Гареева, д 31';
        $ali = Point::makeGeodetic(53.106952, 57.434605);
        $aliAddress = 'Респ Башкортостан, село Старосубхангулово, ул Салавата, уч 50';
        $tz = 'GMT+5';

        // Денис
        Service::query()->create([
            'name' => 'Обдув листьев с помощью вентилятора ',
            'price' => 2100,
            'duration' => 120,
            'user_id' => 1,
            'service_category_id' => 4,
            'city_id' => 1,
            'address' => $denAddress,
            'location' => $den,
            'timezone' => $tz,
        ]);
        Service::query()->create([
            'name' => 'Маникюр',
            'price' => 2100,
            'duration' => 120,
            'user_id' => 1,
            'service_category_id' => 2,
            'city_id' => 1,
            'address' => $denAddress,
            'location' => $den,
            'timezone' => $tz,
        ]);
        Service::query()->create([
            'name' => 'Педикюр',
            'price' => 3100,
            'duration' => 120,
            'user_id' => 1,
            'service_category_id' => 2,
            'city_id' => 1,
            'address' => $denAddress,
            'location' => $den,
            'timezone' => $tz,
        ]);

        Service::query()->create([
            'name' => 'Стрижка мужская',
            'price' => 1100,
            'duration' => 30,
            'user_id' => 1,
            'service_category_id' => 1,
            'city_id' => 1,
            'address' => $denAddress,
            'location' => $den,
            'timezone' => $tz,
        ]);
        Service::query()->create([
            'name' => 'Стрижка детская',
            'price' => 800,
            'duration' => 30,
            'user_id' => 1,
            'service_category_id' => 1,
            'city_id' => 1,
            'address' => $denAddress,
            'location' => $den,
            'timezone' => $tz,

        ]);
        Service::query()->create([
            'name' => 'Стрижка женская',
            'price' => 1800,
            'duration' => 60,
            'user_id' => 1,
            'service_category_id' => 1,
            'city_id' => 1,
            'address' => $denAddress,
            'location' => $den,
            'timezone' => $tz,
        ]);
        Service::query()->create([
            'name' => 'Консультация психолого с использованием волшебный камней из Бурзяна!',
            'price' => 1200,
            'duration' => 60,
            'user_id' => 1,
            'service_category_id' => 3,
            'city_id' => 1,
            'address' => $denAddress,
            'location' => $den,
            'timezone' => $tz,
        ]);
        Service::query()->create([
            'name' => 'Консультация психолога 30 минут',
            'price' => 600,
            'duration' => 30,
            'user_id' => 1,
            'service_category_id' => 3,
            'city_id' => 1,
            'address' => $denAddress,
            'location' => $den,
            'timezone' => $tz,
        ]);
        // Тайфур
        Service::query()->create([
            'name' => 'Стрижка мужская',
            'price' => 1200,
            'duration' => 30,
            'user_id' => 2,
            'service_category_id' => 1,
            'city_id' => 4,
            'address' => $taiAddress,
            'location' => $tai,
            'timezone' => $tz,
        ]);

        Service::query()->create([
            'name' => 'Стрижка женская',
            'price' => 1800,
            'duration' => 60,
            'user_id' => 2,
            'service_category_id' => 1,
            'city_id' => 4,
            'address' => $taiAddress,
            'location' => $tai,
            'timezone' => $tz,
        ]);
        // Алина из Старосубхангулово

        Service::query()->create([
            'name' => 'Стрижка мужская',
            'price' => 1100,
            'duration' => 30,
            'user_id' => 3,
            'service_category_id' => 1,
            'city_id' => 3,
            'address' => $aliAddress,
            'location' => $ali,
            'timezone' => $tz,
        ]);

        Service::query()->create([
            'name' => 'Стрижка детская',
            'price' => 800,
            'duration' => 30,
            'user_id' => 3,
            'service_category_id' => 1,
            'city_id' => 3,
            'address' => $aliAddress,
            'location' => $ali,
            'timezone' => $tz,
        ]);

        Service::query()->create([
            'name' => 'Стрижка женская',
            'price' => 1800,
            'duration' => 60,
            'user_id' => 3,
            'service_category_id' => 1,
            'city_id' => 3,
            'address' => $aliAddress,
            'location' => $ali,
            'timezone' => $tz,
        ]);
    }
}
