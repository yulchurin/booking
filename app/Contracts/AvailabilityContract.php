<?php

namespace App\Contracts;

use App\Models\User;
use App\Models\Service;
use Carbon\CarbonInterface;

interface AvailabilityContract
{
    public function available(Service $service, CarbonInterface $start): bool;

    public function getAvailableSlots(Service $service, string $date, int $quant): array;

    public function getCalendarEnd(User $vendor): ?CarbonInterface;
}
