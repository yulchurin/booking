<?php

namespace App\Console\Commands\Tests;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Console\Command;
use App\Notifications\Vendor\BookedNotification;

class SendTgMessageCommand extends Command
{
    protected $signature = 'SendTgMessageCommand {--mode=BookedNotification}';

    protected $description = 'SendTgMessageCommand';

    public function handle(): int
    {
        $st = 'false';
        var_dump((bool) $st);
        //        $option = $this->option('mode');
        //        $this->line($option);
        //        try {
        //            $this->{$option}();
        //        } catch (Exception) {
        //            $this->error('Метод не найден!');
        //        }

        return 0;
    }

    private function BookedNotification()
    {
        $vendor = User::find(1);
        $user = User::find(3);
        $bookAppointment = Appointment::query('vendor_id', $vendor->id)->first();
        $bookAppointment->client_id = $user->id;
        $bookAppointment->save();
        // dd($bookAppointment->service->name);
        // https://github.com/laravel-notification-channels/telegram
        $vendor->notify(new BookedNotification($bookAppointment));
        $this->info('Сообщение отправлено');
    }
}
