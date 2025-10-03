### Booking Mates API

Проверка бота:
https://api.telegram.org/botYOUR_BOT_TOKEN/getWebhookInfo

### Handling timezone

_NOTE: IN DB all in UTC_

```php

$localTime = $this->date->setTimezone(request()->header('Timezone'))->setTime(hour: $hour, minute: $minute);

$localTime->setTimezone(config('app.timezone'));
```

```php
        $workdayPeriods = [];
        $currentPeriodStart = null;
        $previousDate = null;

        foreach ($period as $date) {
            if (IsDayOff::check($date) === false) {
                if ($currentPeriodStart === null) {
                    $currentPeriodStart = $date->copy();
                }
                $previousDate = $date->copy();
            } else {
                if ($currentPeriodStart !== null) {
                    $workdayPeriods[] = \Carbon\CarbonPeriodImmutable::create($currentPeriodStart, $previousDate);
                    $currentPeriodStart = null;
                }
            }
        }

        if ($currentPeriodStart !== null) {
            $workdayPeriods[] = \Carbon\CarbonPeriodImmutable::create($currentPeriodStart, $previousDate);
        }
```
