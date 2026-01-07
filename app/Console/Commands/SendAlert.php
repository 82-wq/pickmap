<?php

namespace App\Console\Commands;

use App\Models\Apply;
use App\Models\ApplyFamily;
use App\Models\ApplyLineup;
use App\Models\Bell;
use App\Models\Lineup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Notification;
use App\Notifications\FirebaseNotification;

class SendAlert extends Command
{
    protected $signature = 'send:alert';
    protected $description = 'Generate bell';
    protected $uniqueUsersId = [];
    protected $bells = [];
    protected $lineupPassExpId = 85;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Processing ...');

        // check Apply Lineup Date
        $deletedUsers = $this->checkApplyLineupDate();

        // get open apply
        $appliesId = Apply::whereStatus('open')
            ->pluck('id')
            ->toArray();

        // get users family
        $usersId = ApplyFamily::whereIn('apply_id', $appliesId)
            ->pluck('user_id')
            ->toArray();

        // unique users
         $uniqueUsers = array_unique($usersId);

        // remove deletedUsers from uniqueUsers
        $this->uniqueUsersId = array_diff($uniqueUsers, $deletedUsers);

        // get lineups
        $lineups = Lineup::whereIn('id', [$this->lineupPassExpId])->get();
        foreach ($lineups as $lineup) {
            $this->bells = [];
            if($lineup->id === $this->lineupPassExpId) {
                $result = $this->expiredPassportUsers($lineup);
                $this->generatePassportNotifications($result, $lineup);
            }
        }

        // finish
        $this->info('Alerts sent successfully.');
    }


    // check apply lineup date
    private function checkApplyLineupDate() {
        // get apply Lineups PassExp
        $applyLineups = ApplyLineup::where('lineup_id', $this->lineupPassExpId)
            ->where('cronjob', 'open')
            ->get();

        // get users
        $applyLineupsUsers = $applyLineups->pluck('user_id')->toArray();
        $users = User::whereIn('id', $applyLineupsUsers)
            ->whereNotNull('passport_expired_at')
            ->get();

        // Check the passport_expired_at has changed
        $deletedApplyLineups = [];
        $recheckUsers = [];
        foreach ($users as $user) {
            $results = ApplyLineup::where('user_id', $user->id)
                ->where('date', '!=', $user->passport_expired_at)
                ->where('lineup_id', $this->lineupPassExpId)
                ->where('cronjob', 'open')
                ->get();

            if (!$results->isEmpty()) {
                array_push($recheckUsers, $results[0]['user_id']);
                foreach ($results as $result) {
                    array_push($deletedApplyLineups, $result['id']);
                    $result->update(['cronjob' => 'close']);
                }
            }
        }

        // remove old bells
        $currentDate = date('Y-m-d', time());
        Bell::whereDate('show_date', '>', $currentDate)
            ->whereHasMorph('bellable', [ApplyLineup::class], function ($query) use ($deletedApplyLineups) {
                $query->whereIn('id', $deletedApplyLineups);
            })
            ->delete();

        return array_diff($applyLineupsUsers, $recheckUsers);
    }

    // expired passport users
    private function expiredPassportUsers ($lineup) {
        $from = date('Y-m-d', time());
        $date = strtotime("$lineup->max_month month", strtotime('now'));
        $to = date('Y-m-d', $date);

        $users = User::whereIn('id', $this->uniqueUsersId)
            ->whereDate('passport_expired_at', '>', $from)
            ->whereDate('passport_expired_at', '<=', $to)
            ->with(['applyFamily' => function ($q) {
                $q->with(['apply' => function ($query) {
                    $query->with(['user']);
                }]);
            }])
            ->get();

        return $users;
    }

    // generate passport notifications
    private function generatePassportNotifications($users, $lineup)
    {
        foreach ($users as $user) {
            foreach ($user->applyFamily as $applyFamily) {
                // store applyLineup
                $applyLineup = ApplyLineup::create([
                    'apply_id' => $applyFamily->apply->id,
                    'lineup_id' => $this->lineupPassExpId,
                    'user_id' => $user->id,
                    'date' => $user->passport_expired_at,
                    'cronjob' => 'open'
                ]);

                // check is_send_alert
                if($lineup->is_send_alert) {
                    // get generated bell & send firebase Notification
                    $this->generateNotifications($lineup, $applyLineup, $applyFamily, $user);
                }
            }
        }

        // store bells
        Bell::insert($this->bells);
    }

    // generate Notifications
    private function generateNotifications($lineup, $applyLineup, $applyFamily, $user) {
        $passport_expired_at = $user->passport_expired_at;
        $time = strtotime($passport_expired_at) - time();
        $month = date('m', $time);
        $days = date('j', $time);
        $counter = $month;
        $client = $this->faFullName($user);
        $main_applicant = $applyFamily->apply->user;
        $firebaseText = '';

        for ($counter; $counter >= 1; $counter--) {
            $left_to_expire = $counter . ' ماه ';
            $show_date_timestamp = strtotime("-$counter month", strtotime($passport_expired_at));
            $show_date = date('Y-m-d H:i:s', $show_date_timestamp);

            // first loop
            if ($counter === $month) {
                $m = ($month - 1) === 0 ? '' : ($month - 1) . ' ماه و ';
                $left_to_expire = $m . $days . ' روز';
                $show_date = date('Y-m-d H:i:s', time());
            }

            $text = str_replace('::passport_expired_at::', date_format(date_create($passport_expired_at), "Y/m/d"), $lineup->text);
            $text = str_replace('::left_to_expire::', $left_to_expire, $text);
            $text = str_replace('::client::', $client, $text);

            // first loop
            if ($counter === $month) {
                $firebaseText = $text;
            }

            $bell = [
                'apply_id' => $applyFamily->apply->id,
                'user_id' => $applyFamily->apply->user_id,
                'visa_id' => $applyFamily->apply->visa_id,
                'title' => $lineup->title,
                'en_title' => null,
                'text' => $text,
                'en_text' => null,
                'bellable_id' => $applyLineup->id,
                'bellable_type' => 'App\Models\ApplyLineup',
                'expert_id' => null,
                'show_date' => $show_date,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];

            // add bell to bells
            array_push($this->bells, $bell);
        }

        // send firebase Notification
        if ($firebaseText != '') {
            $this->firebaseNotification($lineup->title, $firebaseText, $main_applicant);
        }
    }

    // send firebase Notification
    private function firebaseNotification($title, $text, $main_applicant) {
        $tokens = DB::table('personal_access_tokens')
            ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $main_applicant->id])
            ->whereNotNull('notification_token')
            ->pluck('notification_token')
            ->toArray();

        if (count($tokens)) {
            Notification::sendNow(null, new FirebaseNotification($tokens, $title, $text));
        }
    }

    // Fa full name
    private function faFullName($user)
    {
        return $user->first_name . ' ' . $user->last_name;
    }

}
