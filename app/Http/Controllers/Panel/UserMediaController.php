<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\UserMedia;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class UserMediaController extends Controller
{

    protected $feature = 'userMedias';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.userMedia.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $all = [];
        foreach ($request->get("documentList") as $documentID) {
            $data = $request->only(['apply_id', 'user_id', 'visa_id']);
            $userMedia = Media::query()->firstOrCreate(array_merge($data, ['document_id' => $documentID]));
            array_push($all, $userMedia->id);
        }
        if (!empty($all[0])) {
            Media::where($request->only(['apply_id', 'user_id', 'visa_id']))->whereNotIn('id', $all)->delete();
        }
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Media|Media[]|Collection|Model
     */
    public function show($id)
    {
        $userMedia = Media::where('id', $id)->first();
        return success_true($userMedia);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return void
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, $id)
    {
        Media::where(['id' => $id])->update($request->only(['status', 'note', 'status_submit', 'admin_note']));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroy($id)
    {
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = UserMedia::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Media::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with([
            'user',
            'visa',
            'document'
        ])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'            => ($key + 1),
                    'user_id'       => $this->applyButton($value, $value->user->full_name, 'userMedia'),
                    'visa_id'       => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'document_id'   => $this->fileManagerButton($value->url, $value->document_name),
                    'status'        => $this->makeSpan($value->status),
                    'note'          => $this->makeTooltip($value->note, 40),
                    'status_submit' => $this->makeSpan($value->status_submit),
                    'admin_note'    => $this->makeTooltip($value->admin_note, 40),
                    'category_id'   => !empty($value->document->category) ? $value->document->category->full_name : '',
                    'action'        => $this->showModalButton($value->id, 'changeStatusMediaModal', 'userMedias.show'),
                    'upload_userMedia'  => $this->showUploadButton($value->id, 'userMedias.show'),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
