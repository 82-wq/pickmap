<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\Api\MicroService\TranslateController;
use App\Models\ApplyLineup;
use App\Models\Item;
use App\Models\Label;
use App\Models\Lineup;
use App\Models\Media;
use App\Models\Step;
use Artisan;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;
use App\Models\UserItem;
use App\Models\Reservation;
use App\Models\Installment;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Traits\MakeActiveButtonTrait;
use Illuminate\Support\Facades\Session;


class DashbordController extends Controller
{
    use MakeActiveButtonTrait;

    //    protected $feature = 'dashboard';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array|Application|Factory|View
     */
    public function index()
    {
        //ini_set('memory_limit', '1G');
        return view('panel.dashboard.dashboard');
    }


    public function store(Request $request)
    {
        $arr = [
            "mode"                       => $request->get('color-scheme-mode'),
            "width"                      => $request->get('width'),
            "menuPosition"               => $request->get('menus-position'),
            "sidebar"                    => [
                "color"    => $request->get('leftsidebar-color'),
                "size"     => $request->get('leftsidebar-size'),
                "showuser" => $request->get('leftsidebar-user') == 'fixed' ? true : false,
            ],
            "topbar"                     => [
                "color" => $request->get('topbar-color'),
            ],
            "showRightSidebarOnPageLoad" => true
        ];

        User::query()->where('id', Auth::id())->update(['theme_details' => $arr]);

        return 1;
    }

    public function show($id, Request $request)
    {

        app()->setLocale($request->get('lang'));
        Session::put('lang', $request->get('lang'));
        $user = User::query()->where(['id' => Auth::id()])->update(['lang' => $request->get('lang')]);
        return redirect()->back();
    }

}
