<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendNotificationsToUser extends Command
{
    protected $signature = 'SendNotificationsToUser {--mode=morning}';

    protected $description = 'Отправка уведомлений';

    public function handle(): int
    {
        /*
         * Получаем все  записи на сегодня.
         * Нужна таблица чтоб отмечать что отправляли уже уведомление?
         */

        return 0;
    }
}
