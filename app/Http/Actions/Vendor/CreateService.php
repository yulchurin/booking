<?php

namespace App\Http\Actions\Vendor;

use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Str;
use App\Exceptions\ActionException;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\ServiceResource;
use App\Repositories\ServiceRepository;
use App\Http\Requests\Vendor\ServiceRequest;

class CreateService
{
    public function __invoke(ServiceRequest $request): ServiceResource
    {
        /** @var User $user */
        $user = $request->user();
        $service = new Service;
        $service->user()->associate($user);

        if ($user->link === null) {
            $link = hash('adler32', "{$user->id}-{$user->secret}");

            if (User::query()->where('link', $link)->exists()) {
                $link = hash('adler32', "{$user->id}-{$user->secret}" . Str::random(30) . Str::uuid()->toString());
            }

            if (User::query()->where('link', $link)->exists()) {
                $link = null;
                Log::warning("Link {$link} already exists for user {$user->id}");
            }

            $user->link = $link;
            $user->save();
        }

        if ($user->services()->count() >= 10) {
            throw new ActionException('You can have only 10 services in free plan');
        }

        $repo = new ServiceRepository($service);
        $service = $repo->saveByData($request->toData());

        return ServiceResource::make($service);
    }
}
