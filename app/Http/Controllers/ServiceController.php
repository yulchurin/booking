<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\City;
use App\Models\Service;
use Illuminate\Http\Request;
use Clickbar\Magellan\Database\PostgisFunctions\ST;

class ServiceController
{
    private int $userId;

    public function __construct()
    {
        $this->userId = request()->user->id;
    }

    public function index()
    {
        $userId = request()->input('user_id', $this->userId);

        return Service::with('serviceCategory')->whereUserId($userId)->get();
    }

    /*
     * https://github.com/clickbar/laravel-magellan
     */
    public function search(Request $request)
    {
        $cityId = $request->input('city_id', request()->user->city_id);
        $search = $request->input('search');
        $serviceCategoryId = $request->input('service_category_id');
        $city = City::query()->find($cityId);

        $servicesQuery = Service::query();

        if ($city) {
            $radius = $request->radius ?? 5000; // 1km по умолчанию

            $cities = City::query()
                ->select('id')
                ->where(ST::distanceSphere($city->location, 'location'), '<=', $radius)->orderBy(
                    ST::distanceSphere($city->location, 'location')
                )->limit(100)->get()->toArray();

            $servicesQuery->whereIn('city_id', $cities);
        }

        if ($search) {
            $servicesQuery->where('name', 'like', '%' . $search . '%');
        }

        if ($serviceCategoryId) {
            $servicesQuery->where('service_category_id', $serviceCategoryId);
        }
        $servicesQuery->with('user');
        $servicesQuery->with('city');

        $services = $servicesQuery->with('serviceCategory')->take(50)->get();
        $groupedServices = [];
        foreach ($services as $service) {
            $groupedServices[$service->service_category_id]['category'] = $service->serviceCategory;
            $groupedServices[$service->service_category_id]['services'][] = $service;
        }
        unset($services);
        $services = $groupedServices;

        return $services;
    }

    public function store(Request $request)
    {
        $arInput = [
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'user_id' => $this->userId,
        ];
        if (Service::query()->where($arInput)->exists()) {
            throw new Exception('Услуга с таким названием и ценой уже существует');
        }

        return Service::create($arInput);
    }

    public function show(string $id)
    {
        return Service::query()->with('City', 'serviceCategory')->whereId($id)->first();
    }

    public function update(Request $request, string $id)
    {
        $service = Service::query()->whereUserId($this->userId)->whereId($id)->firstOrFail();
        $arInput = [
            'name' => $request->input('name'),
            'price' => $request->input('price'),
        ];
        $service->fill($arInput)->save();
    }

    public function destroy(string $id)
    {
        return Service::query()->whereUserId($this->userId)->whereId($id)->first()?->delete();
    }
}
