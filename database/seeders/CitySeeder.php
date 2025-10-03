<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;
use App\Services\DaData\DaDataCityFactory;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        City::query()->create([
            'name' => 'Шамонино',
            'address' => 'Респ Башкортостан, Уфимский р-н, деревня Шамонино',
            'fias_id' => '6e612462-71e9-46c1-9af2-f7b76083d3cd',
            'location' => '0101000020E61000008A9125732C1B4C40B1BFEC9E3C544B40',
            'timezone' => 'GMT+5',
        ]);

        City::query()->create([
            'name' => 'Шмидтово',
            'address' => 'Респ Башкортостан, Уфимский р-н, деревня Шмидтово',
            'fias_id' => '3f471464-01fb-457b-9835-394f0bd86fb3',
            'location' => '0101000020E61000003A765089EB184C40FF428F183D534B40',
            'timezone' => 'GMT+5',
        ]);

        City::query()->create([
            'name' => 'Старосубхангулово',
            'address' => 'Респ Башкортостан, село Старосубхангулово',
            'fias_id' => 'b7ffcf85-1af7-4d5d-b01b-71c6c9586c28',
            'location' => '0101000020E6100000B5C2F4BD86B84C40732F302B148D4A40',
            'timezone' => 'GMT+5',
        ]);

        $factory = new DaDataCityFactory;
        $factory->byLocation(latitude: 54.69641112999998, longitude: 56.277580259999986);
    }
}
