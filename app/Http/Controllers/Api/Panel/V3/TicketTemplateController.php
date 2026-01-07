<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Requests\Api\Panel\V3\TicketAssign\StoreRequest;
use App\Http\Resources\Panel\V3\TicketAssignResource;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function Symfony\Component\String\s;

class TicketTemplateController extends Controller
{
    protected $feature = 'ticket-template';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $list = TicketTemplate::Filter($request);
        if (!empty($request->get('search'))) {
            $list = TicketTemplate::WhereLike($request->get('search'));
        }
        //-1 for all user
        $list = $list->whereIn('user_id', [-1, Auth::id()])->orderBy('id', 'DESc')->get();
        return success_true($list);
    }

    public function store(Request $request)
    {
        $froalaCopyRight = '<p data-f-id="pbf" style="text-align: center; font-size: 14px; margin-top: 30px; opacity: 0.65; font-family: sans-serif;">Powered by <a href="https://www.froala.com/wysiwyg-editor?pb=1" title="Froala Editor">Froala Editor</a></p>';
        $froalaCopyRight2 = 'Powered by';
        $froalaCopyRight3 = 'Froala Editor';
        $validate = $request->validate(
            [
                'user_id' => 'required|numeric|exists:users,id',
                'title' => 'required|string|max:191',
                'content' => 'required|string',
            ]
        );
        $save = new TicketTemplate();
        $save->user_id = ($request->get('forAll') && $request->get('forAll') == 1) ? -1 : Auth::user()->id;
        $save->content = str_replace([$froalaCopyRight, $froalaCopyRight2, $froalaCopyRight3], '', $request->get('content'));
        $save->title = $request->get('title');
        $save->save();
        $save->refresh();
        return success_true($save);
    }

    public function show($id, Request $request)
    {
        $item = TicketTemplate::query()->where(['id' => $id])->firstOrFail();
        return success_true($item);
    }

    public function update($id, Request $request)
    {
        $froalaCopyRight = '<p data-f-id="pbf" style="text-align: center; font-size: 14px; margin-top: 30px; opacity: 0.65; font-family: sans-serif;">Powered by <a href="https://www.froala.com/wysiwyg-editor?pb=1" title="Froala Editor">Froala Editor</a></p>';
        $froalaCopyRight2 = 'Powered by';
        $froalaCopyRight3 = 'Froala Editor';

        $validate = $request->validate(
            [
                'id' => 'required|numeric|exists:ticket_template,id',
                'user_id' => 'required|numeric|exists:users,id',
                'title' => 'required|string|max:191',
                'content' => 'required|string',
            ]
        );

        $item = TicketTemplate::query()->where(['id' => $id])->firstOrFail();
        $item->title = $request->get('title');
        $item->content = str_replace([$froalaCopyRight, $froalaCopyRight2, $froalaCopyRight3], '', $request->get('content'));
        $item->save();
        $item->refresh();
        return success_true($item);
    }

    public function destroy($id, Request $request)
    {
        $item = TicketTemplate::query()->where(['id' => $id,'user_id'=>Auth::id()])->first()->delete();
        return success_true($item);
    }
}
