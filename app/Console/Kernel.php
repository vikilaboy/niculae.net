<?php

namespace App\Console;

use App\Console\Commands\Nbb;
use App\Console\Commands\Rtf;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('currency:update-rates')->dailyAt('17:00');
        $schedule->command(Rtf::class)->mondays()->at('17:30');
        $schedule->command(Nbb::class)->lastDayOfMonth()->at('17:35');
    }

    protected function scheduleTimezone(): string
    {
        return 'Europe/Bucharest';
    }
    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
