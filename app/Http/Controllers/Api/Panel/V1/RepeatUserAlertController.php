<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\RepeatUserAlert\StoreRequest;
use App\Http\Requests\Api\Panel\V1\RepeatUserAlert\UpdateRequest;
use App\Models\RepeatUserAlert;

class RepeatUserAlertController extends Controller
{
    protected $feature = 'user_alert';
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function store(StoreRequest $request)
    {
        RepeatUserAlert::create(MagicQuery(RepeatUserAlert::columns(), collect($request->validated()), collect(null)));
        return success_true([],__('created successfully'));
    }

    public function update(UpdateRequest $request)
    {
        $repeat = RepeatUserAlert::findOrFail($request->id);
        $repeat->update(MagicQuery(RepeatUserAlert::columns(), collect($request->validated()), collect($repeat)));
        $repeat->refresh();
        return success_true([], __('updated successfully'));
    }

    public function destroy($id)
    {
        $repeat = RepeatUserAlert::findOrFail($id);
        $repeat->delete();
        return success_true(null, __('deleted successfully'));
    }

}
