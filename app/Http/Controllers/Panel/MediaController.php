<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Apply;
use App\Models\Media;
use App\Models\User;
use App\Models\UserMedia;
use Auth;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;


class MediaController extends Controller
{

    protected $feature = 'medias';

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
            return view('panel.media.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return array
     */
    public function create()
    {
        return 1;
        $media = Media::query()->get();
        $userMedia = UserMedia::query()->get();
        return [
            'all'               => $userMedia->count(),
            'whereNull_file'    => $userMedia->whereNull('file')->count(),
            'whereNotNull_file' => $userMedia->whereNotNull('file')->count(),
            'media_all'         => $media->count(),
            'whereNull_path'    => $media->whereNull('path')->count(),
            'whereNotNull_path' => $media->whereNotNull('path')->count(),
        ];
        $medias = Media::where('is_convert', 0)->with([
            'document.category',
            'new_document.category'
        ])->orderBy('id', 'ASC')->take(2000)->get();
        $user_media_result = [];
        foreach ($medias as $media) {

            $new_doc_id = !empty($media->new_doc_id) ? $media->new_doc_id : $media->document_id;


            $user_media = UserMedia::where([
                'document_id'    => $new_doc_id,
                'mediaable_type' => User::class,
                'mediaable_id'   => $media->new_user_id
            ])->first();


            // calculate media data
            $apply_id = NULL;

            if (!empty($media->new_document->category) && $media->new_document->category->model_name == 'documents_visa') {
                $apply_id = $media->apply_id;
            }
            elseif (!empty($media->document->category) && $media->document->category->model_name == 'documents_visa') {
                $apply_id = $media->apply_id;
            }
            $status = $this->changeStatus($media->status);
            $newPath = NULL;
            if (!empty($media->path)) {
                $oldPath = $media->path;
                $newPath = str_replace('/document/', '/file/', $media->path);
                if (Storage::disk('uploads')->exists($oldPath) && !Storage::disk('uploads')->exists($newPath)) {
                    Storage::disk('uploads')->copy($oldPath, $newPath);
                }
            }


            if (!empty($user_media)) {
                $user_media->update([
                    'apply_id'    => $apply_id,
                    'file'        => $newPath,
                    'status'      => $status,
                    'reject_note' => $media->note,
                    'admin_note'  => $media->admin_note,
                    'created_at'  => !empty($media->created_at) ? $media->created_at : $media->updated_at,
                    'updated_at'  => $media->updated_at,
                ]);
            }
            else {
                $user_media = UserMedia::create([
                    'document_id'    => $new_doc_id,
                    'mediaable_type' => User::class,
                    'mediaable_id'   => $media->new_user_id,
                    'apply_id'       => $apply_id,
                    'file'           => $newPath,
                    'status'         => $status,
                    'reject_note'    => $media->note,
                    'admin_note'     => $media->admin_note,
                    'created_at'     => !empty($media->created_at) ? $media->created_at : $media->updated_at,
                    'updated_at'     => $media->updated_at,
                ]);
            }

            $media->update(['is_convert' => 1]);


            $user_media_result[] = [
                'medias'       => $media,
                'user_media'   => $user_media,
                'is_for_apply' => $apply_id,
                'status'       => $status,
                'newUrl'       => $newPath,
            ];

        }
        return "okey";


        //        Media::where('is_okey', 0)->orWhere('new_user_id', 99999999)->update([
        //            'new_user_id'  => NULL,
        //            'relationship' => NULL,
        //            'new_doc_id'   => NULL,
        //            'is_for_user'  => NULL,
        //            'is_okey'      => NULL,
        //        ]);
        //        $media = Media::where('is_okey', 0)->orWhere('new_user_id', 99999999)->with([
        //            'user',
        //            'document',
        //            'new_document',
        //            'new_user'
        //        ])->get();
        //        return ['meysa_count' => $media->count(), 'media' => $media];
        //        $me = Media::where('new_user_id', 99999999)->get()->groupBy('user_id')->keys();
        //        return User::whereIn('id', $me)->get()->pluck('full_name');


        //        $media = Media::where('id', 1217)->with([
        //            'document',
        //            'user'
        //        ])->first();
        //        return [
        //            'media_convert' => $this->dataMedia($media, true),
        //            'partner'       => $media->user->partner,
        //            'children'      => $media->user->children()->orderBy('birth_date', 'ASC')->get(),
        //            'media'         => $media,
        //        ];
        //
        //        return 1;

        // Delete Mohammad zarabadi then main user delete
        Media::query()->where('user_id', 2)->delete();

        // Delete Media then main user delete
        $user_id = User::query()->pluck('id')->toArray();
        Media::query()->whereNotIn('user_id', $user_id)->delete();


        // Delete Media then apply close
        $apply_close = Apply::query()->where('status', 'close')->pluck('id');
        $ss = Media::query()->whereNull('path')->whereIn('apply_id', $apply_close)->delete();
        //        return ['count'=>$ss->count(),'media_apply_close'=>$ss];

        $media = Media::whereNull('new_user_id')->with([
            'document',
            'user'
        ])->orderBy('id', 'ASC')->take(5000)->get();


        return $this->covertMedia($media);
    }


    public function changeStatus($status)
    {
        $userStatus = Null;
        if ($status == 'pendding') {
            $userStatus = 'pending';
        }
        elseif ($status == 'accept') {
            $userStatus = 'accepted';
        }
        elseif ($status == 'reject') {
            $userStatus = 'rejected';
        }
        return $userStatus;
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
            $media = Media::query()->firstOrCreate(array_merge($data, ['document_id' => $documentID]));
            array_push($all, $media->id);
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
     * @return JsonResponse
     */
    public function show($id)
    {
        $media = Media::where('id', $id)->first();
        return success_true($media);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Application|Factory|View|JsonResponse
     */
    public function edit($id, Request $request)
    {
        if ($request->ajax()) {
            //            return $request->all();
            if (!empty($request->media_id) && !empty($request->isOk)) {
                $is_okey = $request->isOk == 'yes' ? 1 : 0;
                Media::where('id', $request->media_id)->update(['is_okey' => $is_okey]);
            }
            $media = Media::whereNotNull([
                'path',
                'new_doc_id',
                'new_user_id'
            ])->where('new_user_id', '!=', 99999999)->whereNull('is_okey')->where(['expert_id' => Auth::id()])->with([
                'document',
                'user',
                'new_document',
                'new_user'
            ])->orderBy('id', 'ASC')->first();
            if (empty($media)) {
                $media = Media::whereNotNull([
                    'path',
                    'new_doc_id',
                    'new_user_id'
                ])->where('new_user_id', '!=', 99999999)->whereNull('expert_id')->with([
                    'document',
                    'user',
                    'new_document',
                    'new_user'
                ])->orderBy('id', 'ASC')->first();
                if (!empty($media)) {
                    $media->update(['expert_id' => Auth::id()]);
                }

            }

            $medias = Media::select('id', 'path', 'expert_id', 'is_okey')->whereNotNull([
                'path',
                'new_doc_id',
                'new_user_id'
            ])->where('new_user_id', '!=', 99999999)->get();

            $mediaOk = $medias->whereNotNull('is_okey')->count();
            $mediaOkExpert = $medias->where('expert_id', Auth::id())->whereNotNull('is_okey')->count();
            $mediaAll = $medias->count();

            return success_true([
                'media'         => $media,
                'mediaOk'       => $mediaOk,
                'mediaOkExpert' => $mediaOkExpert,
                'mediaAll'      => $mediaAll
            ], 'بروزرسانی با موفقیت انجام شد');
        }

        return view('panel.media.edit');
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
        $q = Media::Filter($request);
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
                    'user_id'       => $this->applyButton($value, $value->user->full_name, 'media'),
                    'visa_id'       => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'document_id'   => $this->fileManagerButton($value->url, $value->document_name),
                    'status'        => $this->makeSpan($value->status),
                    'note'          => $this->makeTooltip($value->note, 40),
                    'status_submit' => $this->makeSpan($value->status_submit),
                    'admin_note'    => $this->makeTooltip($value->admin_note, 40),
                    'category_id'   => !empty($value->document->category) ? $value->document->category->full_name : '',
                    'action'        => $this->showModalButton($value->id, 'changeStatusMediaModal', 'medias.show'),
                    'upload_media'  => $this->showUploadButton($value->id, 'medias.show'),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


    public function covertMedia($medias)
    {
        $convert = [];
        $error = [];
        foreach ($medias as $media) {
            $old_media = $this->dataMedia($media);
            if (!empty($old_media['find_user']['id'])) {
                Media::where('id', $old_media['id'])->update([
                    'new_user_id'  => $old_media['find_user']['id'],
                    'relationship' => $old_media['find_user']['relationship'],
                    'new_doc_id'   => $old_media['new_document_id'],
                    'is_for_user'  => $old_media['is_for_user'],
                ]);
                $convert[] = [
                    'old_media' => $old_media,
                ];
            }
            else {
                Media::where('id', $old_media['id'])->update([
                    'new_user_id' => 99999999,
                    'new_doc_id'  => $old_media['new_document_id'],
                    'is_for_user' => $old_media['is_for_user'],
                ]);
                $error[] = [
                    'old_media' => $old_media,
                ];
            }
        }
        return [
            'convert_count' => count($convert),
            'error_count'   => count($error),
            //            'convert'       => $convert,
            'error'         => $error
        ];
    }

    public function dataMedia($media, $family = false)
    {
        $main_user = User::where('id', $media->user_id)->with('partner')->first();
        $partner = $main_user->partner;
        $children = $main_user->children()->orderBy('birth_date', 'ASC')->get();
        $doc_relationship = '';
        $doc_for_child = false;
        $gender = NULL;
        $childNumber = NULL;
        if (str_contains($media->document->name, 'وابسته')) {
            $doc_for_child = true;
            if (str_contains($media->document->name, 'اول')) {
                $childNumber = 1;
            }
            elseif (str_contains($media->document->name, 'دوم')) {
                $childNumber = 2;
            }
            elseif (str_contains($media->document->name, 'سوم')) {
                $childNumber = 3;
            }
            elseif (str_contains($media->document->name, 'چهارم')) {
                $childNumber = 4;
            }
        }
        elseif (str_contains($media->document->name, 'خانم')) {
            $doc_for_child = false;
            $gender = 'female';
        }
        elseif (str_contains($media->document->name, 'آقا')) {
            $doc_for_child = false;
            $gender = 'male';
        }

        $find_user = $this->findUser($main_user, $partner, $children, $doc_for_child, $childNumber, $gender);


        $result = [
            'id'              => $media->id,
            'apply_id'        => $media->apply_id,
            'user_id'         => $media->user_id,
            'document_id'     => $media->document_id,
            'path'            => $media->path,
            'status'          => $media->status,
            'created_at'      => $media->created_at,
            'updated_at'      => $media->updated_at,
            'document_name'   => $media->document->name,
            'new_document_id' => $media->document->new_document_id,
            'is_for_user'     => !empty($media->document->is_for_user) ? 1 : 0,
            'find_user'       => $find_user,
        ];
        if ($family) {
            $result['family'] = [
                'main_user' => $this->dataUser($main_user, true, 'نفر اصلی  '),
                'partner'   => $this->dataUser($partner, true, 'همسر '),
                'children'  => $this->allChildren($children, false),
            ];
        }
        return $result;
    }

    public function findUser($main_user, $partner, $children, $doc_for_child, $childNumber, $gender)
    {
        if ($doc_for_child) {
            $user = $this->findChildren($children, $childNumber);;
        }
        elseif (!empty($gender)) {
            if (!empty($main_user) && $main_user->gender == $gender) {
                $user = $this->dataUser($main_user, true, 'نفر اصلی ');
            }
            elseif (!empty($partner) && $partner->gender == $gender) {
                $user = $this->dataUser($partner, true, 'همسر ');
            }
            else {
                $user = null;
            }
        }
        else {
            $user = $this->dataUser($main_user, true, 'نفر اصلی ');
        }
        return $user;
    }

    public function dataUser($user, $dependent = true, $relationship = '')
    {
        return [
            'id'           => $user->id,
            'is_dependent' => $dependent,
            'name'         => $user->first_name . ' ' . $user->last_name,
            'gender'       => $user->gender,
            'birth_date'   => $user->birth_date,
            'is_married'   => $user->is_married,
            'relationship' => $relationship,
            'age'          => $this->age($user->birth_date),
        ];
    }

    public function findChildren($children, $number)
    {
        $index = $number - 1;
        $children = $this->allChildren($children);
        if (!empty($children[$index])) {
            return $children[$index];
        }
        return [];
    }

    public function allChildren($children, $children_dependent = true)
    {
        $DependentChildren = [];
        $IndependentChildren = [];
        foreach ($children as $key => $child) {
            $check = $this->AgeLessThan($child->birth_date);
            if ($check) {
                $DependentChildren[$key] = $this->dataUser($child, $check, $this->getChildNum($key + 1));
            }
            else {
                $IndependentChildren[$key] = $this->dataUser($child, $check, $this->getChildNum($key + 1));
            }
        }
        if ($children_dependent) {
            return $DependentChildren;
        }
        else {
            return [
                'AgeOlderThan' => $IndependentChildren,
                'AgeLessThan'  => $DependentChildren
            ];
        }
    }

    public function getChildNum($number)
    {
        if ($number == 1) {
            return 'فرزند اول';
        }
        elseif ($number == 2) {
            return 'فرزند دوم';
        }
        elseif ($number == 3) {
            return 'فرزند سوم';
        }
        elseif ($number == 4) {
            return 'فرزند چهارم';
        }
    }

    public function AgeLessThan($date, $age = 70)
    {
        $carbon = Carbon::parse($date)->diff(\Carbon\Carbon::now());
        return ($carbon->y < $age) ? true : false;
    }

    public function age($date)
    {
        $age = "";
        $carbon = Carbon::parse($date)->diff(\Carbon\Carbon::now());
        if (!empty($carbon->y)) {
            $age .= $carbon->y . ' ' . __("Years") . ' ';
        }
        if (!empty($carbon->m)) {
            $age .= $carbon->m . ' ' . __("Months") . ' ';
        }
        if (!empty($carbon->d)) {
            $age .= $carbon->d . ' ' . __("Days") . ' ';
        }
        return $age;
    }
}
