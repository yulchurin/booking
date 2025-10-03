<?php

namespace App\Http\Actions\Schedule;

use Exception;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\ScheduleResource;
use App\Services\Booking\ScheduleService;
use App\Exceptions\UnauthenticatedException;
use App\Http\Requests\Vendor\ScheduleRequest;
use Symfony\Component\HttpFoundation\Response;

class UpdateSchedule
{
    public function __invoke(Schedule $schedule, ScheduleRequest $request): ScheduleResource|JsonResponse
    {
        if ($schedule->user_id !== $request->user()->id) {
            throw new UnauthenticatedException;
        }

        $service = new ScheduleService($request->user(), $request->toData());

        try {
            return new ScheduleResource($service->updateSchedule($schedule));
        } catch (Exception $exception) {
            return err(message: $exception->getMessage(), code: Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}
