<?php

namespace App\Http\Actions\Schedule;

use Exception;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\ScheduleResource;
use App\Services\Booking\ScheduleService;
use App\Http\Requests\Vendor\ScheduleRequest;
use Symfony\Component\HttpFoundation\Response;

class CreateSchedule
{
    public function __invoke(ScheduleRequest $request): ScheduleResource|JsonResponse
    {
        $service = new ScheduleService($request->user(), $request->toData());

        try {
            return new ScheduleResource($service->createSchedule());
        } catch (Exception $exception) {
            return err(message: $exception->getMessage(), code: Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}
