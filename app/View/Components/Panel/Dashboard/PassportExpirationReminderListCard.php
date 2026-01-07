<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\ApplyLineup;
use Illuminate\View\Component;
use function now;
use function request;
use function view;

class PassportExpirationReminderListCard extends Component
{
    public $lineups;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->lineups= ApplyLineup::Filter(request())
            ->whereDate("date", "<=", now()->addDays(60))
            ->whereDate("date", ">=", now())
            ->whereIn('lineup_id', [16, 17, 18, 19, 20, 21])->with(['apply.user','apply.visa', 'lineup'])->orderBy('date')->get();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('panel.dashboard.passport-expiration-list-card');
    }
}
