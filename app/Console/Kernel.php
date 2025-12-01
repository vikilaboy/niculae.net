<?php

namespace App\Console;

use App\Console\Commands\PrimeHire;
use App\Console\Commands\Rtf;
use App\Console\Commands\SubmitAndGo;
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
        $schedule->command('currency:update-rates')->dailyAt('14:15');
        $schedule->command(Rtf::class)->mondays()->at('14:30');
        $schedule->command(SubmitAndGo::class)->lastDayOfMonth()->at('14:18');
        $schedule->command(PrimeHire::class)->monthlyOn(1, '15:00');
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
