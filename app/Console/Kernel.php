<?php

namespace App\Console;


use App\Console\Commands\CheckLevelScore;
use Illuminate\Console\Scheduling\Schedule;
use App\Console\Commands\CheckOrdersStatus;
use App\Console\Commands\SyncProducts;
use App\Console\Commands\TelegramUsersStatement;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        $schedule->job(new CheckOrdersStatus)->everyMinute();
        // $schedule->job(new SyncProducts)->everyFiveMinutes();
        // $schedule->job(new CheckLevelScore)->monthly();
        // $schedule->job(new TelegramUsersStatement)->daily();

        
        //backup
        //$schedule->command('backup:clean')->everyTenMinutes();
        //$schedule->command('backup:run')->everyTenMinutes();//everyMinute
        //telegram users statement
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
