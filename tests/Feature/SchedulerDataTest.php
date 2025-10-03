<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Service;
use App\Services\Booking\AvailabilityService;

class SchedulerDataTest extends TestCase
{
    public function test_ok(): void
    {
        // request()->headers->set('Timezone', 'Asia/Yekaterinburg');$s=new AvailabilityService;$vendor=User::query()->find(1);$service=Service::query()->find(3);

        // $s = new AvailabilityService;

        // $s->getAvailableSlots($service);

        $this->assertFalse(false);
    }
}
