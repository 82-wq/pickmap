<?php

namespace App\Console\Commands;

use App\Models\Apply;
use App\Models\ApplyFamily;
use App\Models\ApplyLineup;
use App\Models\Lineup;
use App\Models\User;
use Illuminate\Console\Command;

class Over22 extends Command
{
    protected $signature = 'over22:start';
    protected $description = 'Finds users over 22 years old';
    protected $lineupOver22 = 86;
    protected $uniqueUsersId = [];


    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Processing ...');

        // get open apply
        $appliesId = Apply::whereStatus('open')
            ->pluck('id')
            ->toArray();

        // get users family
        $usersId = ApplyFamily::whereIn('apply_id', $appliesId)
            ->pluck('user_id')
            ->toArray();

        // unique users
        $this->uniqueUsersId = array_unique($usersId);

        // get lineups
        $users = $this->over22Users();

        // generate Apply Lineup
        $this->generateApplyLineup($users);

        // finish
        $this->info('Alerts sent successfully.');
    }

    // over22 users
    private function over22Users () {
        $lineup = Lineup::findOrFail($this->lineupOver22);
        $over22Timestamp = strtotime("-22 years", strtotime('now'));
        $from = date('Y-m-d', $over22Timestamp);
        $date = strtotime("$lineup->max_month month", $over22Timestamp);
        $to = date('Y-m-d', $date);

        $users = User::whereIn('id', $this->uniqueUsersId)
            ->whereBetween('birth_date', [$from, $to])
            ->with(['applyFamily' => function ($q) {
                $q->with(['apply' => function ($query) {
                    $query->with(['user']);
                }]);
            }])
            ->get();

        return $users;
    }

    // generate Apply Lineup
    private function generateApplyLineup($users)
    {
        $applyLineupsIdOver22 = ApplyLineup::where('lineup_id', $this->lineupOver22)->pluck('user_id')->toArray();

        foreach ($users as $user) {
            if (in_array($user->id, $applyLineupsIdOver22)) {
                continue;
            }

            foreach ($user->applyFamily as $applyFamily) {
                // store applyLineup
                ApplyLineup::create([
                    'apply_id' => $applyFamily->apply->id,
                    'lineup_id' => $this->lineupOver22,
                    'user_id' => $user->id,
                    'date' => $user->birth_date,
                    'cronjob' => 'close'
                ]);
            }
        }
    }

}
