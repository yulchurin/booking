<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use _PHPStan_772f29794\Symfony\Component\Console\Exception\LogicException;

// тестовый контроллер
class AppointemtController
{
    public function __construct() {}

    public function index(Request $request)
    {
        $userId = $request->input('user_id');
        if (! $userId) {
            throw new LogicException('Укажите id');
        }
        $items = Appointment::query()->where('vendor_id', $userId)->paginate();

        return $items;
    }

    public function user($id)
    {
        $user = User::whereTelegramId($id)->firstOrFail();
        $user->load('followers');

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
