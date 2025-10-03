<?php

/** @noinspection DuplicatedCode */

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $i = 0;
        ServiceCategory::query()->create([
            'name' => 'Парикмахер',
            'sort' => ++$i,
            'code' => 'hairdresser',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Красота',
            'sort' => ++$i,
            'code' => 'beauty',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Здоровье',
            'sort' => ++$i,
            'code' => 'health',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Образование',
            'sort' => ++$i,
            'code' => 'education',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Питание',
            'sort' => ++$i,
            'code' => 'catering',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Автоуслуги',
            'sort' => ++$i,
            'code' => 'mechanics',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Работа',
            'sort' => ++$i,
            'code' => 'handyman',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Стройка',
            'sort' => ++$i,
            'code' => 'building',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Консультации',
            'sort' => ++$i,
            'code' => 'consult',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Спорт',
            'sort' => ++$i,
            'code' => 'sport',
        ]);
        ServiceCategory::query()->create([
            'name' => 'Иное',
            'sort' => ++$i,
            'code' => 'others',
        ]);
    }
}
