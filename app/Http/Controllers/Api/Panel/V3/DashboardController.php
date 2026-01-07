<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\Apply;
use App\Models\Invitation;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;


class DashboardController extends Controller
{

    protected $feature = 'dashboard';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $users = User::query()->count();
        $applies = Apply::query()->count();
        $ticket = Ticket::query()->count();
        $invitation = Invitation::query()->count();
        $return = [
            'users' => $users,
            'applies' => $applies,
            'ticket' => $ticket,
            'invitation' => $invitation,
        ];
        return $return;
    }

}
