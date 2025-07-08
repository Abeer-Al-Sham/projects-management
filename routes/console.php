<?php

use App\Jobs\MarkOverdueTasks;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

return function (Schedule $schedule) {
    $schedule->job(new MarkOverdueTasks())->dailyAt('00:00');
};   



Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

