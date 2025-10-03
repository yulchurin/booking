<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Clickbar\Magellan\Data\Geometries\Point;

class UserController
{
    public function __construct() {}

    public function index()
    {
        $user = request()->user();
        $user->load('city');

        return $user;
    }

    public function user($id)
    {
        $user = User::select(
            [
                'id',
                'name',
                'nickname',
            ]
        )->whereId($id)->firstOrFail();
        //  $user->load('followers');

        $user->load('services.serviceCategory');
        $groupedServices = [];
        foreach ($user->services as $service) {
            $groupedServices[$service->service_category_id]['category'] = [
                'id' => $service->serviceCategory->id,
                'name' => $service->serviceCategory->name,
                'code' => $service->serviceCategory->code,
            ];

            $groupedServices[$service->service_category_id]['services'][] = $service;
        }
        unset($user->services);
        $user->grouped_services = $groupedServices;

        return $user;
    }

    public function setCity(Request $request)
    {
        $user = request()->user();
        $arInput = [
            'geo_lat' => $request->input('geo_lat'),
            'geo_lon' => $request->input('geo_lon'),
            'name' => $request->input('name'),
        ];
        $city = City::create(
            [
                'name' => $request->input('name'),
                'fias_id' => $request->input('fias_id'),
                'location' => Point::makeGeodetic($request->input('geo_lat'), $request->input('geo_lon')),
            ]
        );
        $user->city_id = $city->id;
        $user->save();

        return ok();
    }

    public function userList()
    {
        $user = User::select(['id', 'name', 'nickname'])->get();

        return $user;
    }

    // Подписаться на пользователя

    public function follow(User $user)
    {
        // Проверяем, чтобы пользователь не подписывался на себя
        if (Auth::id() === $user->id) {
            return response()->json(['message' => 'You cannot follow yourself.'], 400);
        }

        // Подписываемся
        Auth::user()->followings()->attach($user->id);

        return response()->json(['message' => 'You are now following ' . $user->name]);
    }

    // Отписаться от пользователя
    public function unfollow(User $user)
    {
        // Отписываемся
        Auth::user()->followings()->detach($user->id);

        return response()->json(['message' => 'You have unfollowed ' . $user->name]);
    }
}
