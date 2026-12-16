<?php

namespace App\Console;

use App\Models\RevokedBrowserSession;
use App\Models\SearchLog;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Config;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('backup:dbbackup')->daily();
        $schedule->command('backup:cleanup --days=7')->weekly();
        $schedule->command('posts:publish-scheduled')
            ->everyMinute()
            ->withoutOverlapping(10)
            ->onOneServer();
        $schedule->command('model:prune', ['--model' => [RevokedBrowserSession::class, SearchLog::class]])->monthlyOn(1, '12:00');
       
        if(app()->isLocal() && (bool) Config::get('telescope.enabled')){
            $schedule->command('telescope:prune')->daily();
        }
        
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
