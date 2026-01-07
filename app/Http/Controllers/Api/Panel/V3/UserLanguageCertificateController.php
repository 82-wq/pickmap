<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\LanguageCertificate\StoreRequest;
use App\Http\Requests\Api\Panel\V3\LanguageCertificate\UpdateRequest;
use App\Http\Resources\Panel\V3\LanguageCertificateResource;
use App\Models\LanguageCertificate;
use Illuminate\Http\Request;


class UserLanguageCertificateController extends Controller
{

    protected $feature = 'language-certificate';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = LanguageCertificate::query()->where(['user_id'=>$user_id])->get();
        return success_true(LanguageCertificateResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $item = LanguageCertificate::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new LanguageCertificateResource($item));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = LanguageCertificate::create(MagicQuery(LanguageCertificate::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new LanguageCertificateResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $save = LanguageCertificate::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $save->update(MagicQuery(LanguageCertificate::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new LanguageCertificateResource($save),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        LanguageCertificate::query()->where(['user_id'=>$user_id,'id'=>$id])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
