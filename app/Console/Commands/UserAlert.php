<?php

namespace App\Console\Commands;

use App\Models\Apply;
use App\Models\Bell;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\UserAlert as UserAlertModel;
use Illuminate\Support\Facades\DB;
use App\Notifications\FirebaseNotification;
use Notification;

class UserAlert extends Command
{
    protected $signature = 'userAlert:send';
    protected $description = 'Send user alert';
    protected $alertsArray = [];

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('processing ...');

        $alerts = UserAlertModel::with(['visas', 'repeat'])
            ->where('is_active', 1)
            ->get();

        // check isset alerts
        if($alerts->isEmpty()) {
            $this->alert('There are no alerts.');
            return 0;
        }


        foreach ($alerts as $alert) {

            // check isset visas
            if($alert->visas->isEmpty()) {
                $this->info($alert->en_name . ' ,does not have visas.');
                continue;
            }

            // check isset repeat
            if($alert->repeat->isEmpty()) {
                $this->info($alert->en_name . ' does not have repeat.');
                continue;
            }

            // get appliesId & usersId
            $visas = $alert->visas()->pluck('visa_id')->toArray();
            $appliesId = Apply::whereIn('visa_id', $visas)
                ->whereStatus('open')
                ->pluck('id')
                ->toArray();
            $usersId = DB::table('apply_family')
                ->whereIn('apply_id', $appliesId)
                ->pluck('user_id')
                ->toArray();
            $uniqueUsersId = array_unique($usersId);

            // generate dates
            if (in_array($alert->en_slug, ['16th-birthday', '18th-birthday'])) {
                $this->generateBirthday($alert, $uniqueUsersId);
            }
            else if ($alert->en_slug === 'passport-expired') {
                $this->generatePassportExpired($alert, $uniqueUsersId);
            }
            else {
                $this->alert('No code has been written for this alert. (' . $alert->en_name . ')');
                continue;
            }
        }


        // get Users By Date
        $this->getUsersByDate();

        dd($this->alertsArray);

        // send notification
        $this->sendNotification();

        // finish
        $this->info('Alerts sent successfully.');
    }


    // generate format - repeat_user_alert
    private function generateFormat($alert) {
        $action = $alert->action_type === 'after' ? '+' : '-';
        $number = $alert->number;
        $type = $alert->date_type;
        return $action.$number. ' ' .$type;
    }

    // generate birthday
    private function generateBirthday($alert, $usersId) {
        $timestamp = '';
        if($alert->en_slug === '16th-birthday') {
            $timestamp = strtotime('-16 year');
        } elseif ($alert->en_slug === '18th-birthday') {
            $timestamp = strtotime('-18 year');
        }

        foreach ($alert->repeat as $row) {
            $format = $this->generateFormat($row);
            $date = strtotime($format, $timestamp);
            $array = [
                'date'  => date('Y-m-d', $date),
                'repeat' => $row,
                'alert' => $alert,
                'usersId' => $usersId
            ];

            array_push($this->alertsArray, $array);
        }
    }

    // generate passport expired
    private function generatePassportExpired($alert, $usersId) {
        $timestamp = strtotime('now');
        foreach ($alert->repeat as $row) {
            $format = $this->generateFormat($row);
            $date = strtotime($format, $timestamp);
            $array = [
                'date'  => date('Y-m-d', $date),
                'repeat' => $row,
                'alert' => $alert,
                'usersId' => $usersId
            ];
            array_push($this->alertsArray, $array);
        }
    }

    // get users by date
    private function getUsersByDate () {
        foreach ($this->alertsArray as &$row) {
            $slug = $row['alert']['en_slug'];
            $users = User::whereIn('id', $row['usersId']);

            if (in_array($slug, ['16th-birthday', '18th-birthday'])) {
                $users->whereDate('birth_date', $row['date']);
            }
            else if ($slug === 'passport-expired') {
                $users->whereDate('passport_expired_at', $row['date']);
            }

            $row['usersId'] = '';
            $row['users'] = $users->pluck('id')->toArray();
        }
    }

    // send notification
    private function sendNotification() {
        $bells = [];

        foreach ($this->alertsArray as $row) {
            $title = $row['repeat']['title'];
            $text = $row['repeat']['text'];
            $enTitle = $row['repeat']['en_title'];
            $enText = $row['repeat']['en_text'];
            $bellableType = 'App\Models\RepeatUserAlert';
            $bellableId = $row['repeat']['id'];

            foreach ($row['users'] as $userId) {
                $bell = [
                    'apply_id'  => null,
                    'user_id'   => $userId,
                    'visa_id'   => null,
                    'title'     => $title,
                    'en_title'  => $enTitle,
                    'text'      => $text,
                    'en_text'   => $enText,
                    'expert_id' => null,
                    'bellable_type' => $bellableType,
                    'bellable_id' => $bellableId,
                    'show_date' => Carbon::now(),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];

                array_push($bells, $bell);
            }

            // send notification
            $tokens = DB::table('personal_access_tokens')
                ->where('tokenable_type', 'App\Models\User')
                ->whereIn('tokenable_id', $row['users'])
                ->whereNotNull('notification_token')
                ->pluck('notification_token')
                ->toArray();
//            Notification::sendNow(null, new FirebaseNotification($tokens, $title, $text));
        }

        // store bells
        Bell::insert($bells);
    }

}
