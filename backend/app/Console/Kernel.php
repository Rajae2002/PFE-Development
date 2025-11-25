<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }


    protected function schedule(Schedule $schedule): void
    {
        // Run the abonnement status update daily
        $schedule->command('abonnement:update-status')->dailyAt('09:00');
    }
}
