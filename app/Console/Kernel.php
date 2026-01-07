<?php

namespace App\Console;

use App\Console\Commands\ApplyAssessmentSendAlert;
//use App\Console\Commands\DbBackup;
//use App\Console\Commands\FileBackup;
//use App\Console\Commands\InstagramPosts;
//use App\Console\Commands\Over22;
use App\Console\Commands\ApplyContractAlert;
use App\Console\Commands\ApplyContractCloseApply;
use App\Console\Commands\ApplyInvitationSendAlert;
use App\Console\Commands\RemoveOldActivityLog;
use App\Console\Commands\RemoveStorageAccessExpired;
//use App\Console\Commands\SendAlert;
use App\Console\Commands\SkillVisaCloseApplyByInvitation;
use App\Console\Commands\TicketClosed;
use App\Console\Commands\TicketSendAlert;
//use App\Console\Commands\UserAlert;
//use App\Console\Commands\VisapickGravityFormSkill;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
//use Illuminate\Support\Facades\DB;
//use function Clue\StreamFilter\fun;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
//        'App\Console\Commands\DbBackup',
//        'App\Console\Commands\FileBackup',
//        'App\Console\Commands\InstagramPosts',
//        'App\Console\Commands\UserAlert',
//        'App\Console\Commands\SendAlert',
//        'App\Console\Commands\Over22',
//        'App\Console\Commands\VisapickGravityFormSkill'
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
//        $schedule->command(DbBackup::class)->everyFifteenMinutes();
//        $schedule->command(FileBackup::class)->dailyAt('12:00');
//        $schedule->command(InstagramPosts::class)->everySixHours();
//        $schedule->command(SendAlert::class)->dailyAt("11:30");
//        $schedule->command(Over22::class)->dailyAt("11:00");
//        $schedule->command(UserAlert::class)->dailyAt('09:00');

        // $schedule->command('inspire')->hourly();
//        Schedule::command('telescope:prune')->daily();
//        Schedule::command('telescope:prune --hours=48')->daily();

//        $schedule->command(VisapickGravityFormSkill::class)->daily();

//        $schedule->call(function (){
//            $list = DB::connection('mysqlGravityForm')
//                ->table('entries')
//                ->where(['send_to_didar_crm'=>0])->first();
//
//            if($list){
//                DB::connection('mysqlGravityForm')
//                    ->table('entries')
//                    ->where(['id'=>$list->id])->update(['send_to_didar_crm'=>1]);
//            }
//        })->everyFiveMinutes();

        //send ticket message alert // SMS // EMail // Firebase notification
        $schedule->command(TicketSendAlert::class)->everyMinute();
        $schedule->command(TicketClosed::class)->daily();
        $schedule->command(RemoveOldActivityLog::class)->daily();
        $schedule->command(RemoveStorageAccessExpired::class)->everyMinute();
        $schedule->command(ApplyAssessmentSendAlert::class)->daily();
        $schedule->command(ApplyInvitationSendAlert::class)->daily();
//        $schedule->command(ApplyContractAlert::class)->daily()->at('08:00:00');
//        $schedule->command(ApplyContractCloseApply::class)->daily()->at('08:00:00');
        $schedule->command(SkillVisaCloseApplyByInvitation::class)->daily();
    }

    protected function scheduleTimezone()
    {
        return 'Asia/Tehran';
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
