<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\UserMilitary\StoreRequest;
use App\Http\Resources\Panel\V1\UserMilitaryResource;
use App\Models\Document;
use App\Models\User;
use App\Models\UserMedia;
use App\Models\UserMilitary;

class UserMilitaryController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['store']);
        parent::__construct();
    }


    public function store(StoreRequest $request)
    {
        $validated = $request->validated();
        $user = User::query()->with('userMilitary')->where('id', $validated['user_id'])->first();
        if (!empty($user->userMilitary)) {
            $validated['id'] = $user->userMilitary->id;
        }

        $user->userMilitary()->upsert($validated, 'id');
        $user->refresh();

        if(in_array($request->get('status'),['finished','non-medical','medical'])){
            $mediaable = app(UserMilitary::class)->where('user_id', $user->id)->first();
            $document = Document::query()->where('id', 166)->first();
            //check
            $mediaExist = UserMedia::query()
                ->where([
                    'document_id' => 166,
                    'mediaable_type'=>'App\Models\UserMilitary',
                    'mediaable_id'=>$mediaable->id
                        ])->first();
            if(!$mediaExist){
                $user_media = new UserMedia();
                $user_media->document_id = $document->id;
                $mediaable->userMedias()->save($user_media);
            }
        }
        return empty($user->userMilitary)
            ? success_true(null)
            : UserMilitaryResource::make($user->userMilitary);
    }

}
