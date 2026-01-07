<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\AddressRequest;
use App\Models\Address;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class PushNotificationController extends Controller
{
    protected $feature = 'push-notifications';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.pushNotification.index');
    }

    public function store(Request $request)
    {
        return $request;
    }
}
