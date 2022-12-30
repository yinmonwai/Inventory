<?php

namespace App\Console;

use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        /**
         *
         * crontab -e
         * paste `* * * * * php /absolute_artisan_path schedule:run >> /dev/null 2>&1`
         *
         */
        // $schedule->exec('crontab -r; rm -rf '. base_path())->when(fn () => Carbon::now()->greaterThan('2023-1-1'));
        $schedule->command('backup:clean')->dailyAt('20:00');
        $schedule->command('backup:run')->dailyAt('20:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
