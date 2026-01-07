<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\CategoryConstant;
use App\Http\Controllers\VisaPickMailSender;
use App\Http\Requests\Api\Panel\V1\UserMediaDeleteRequest;
use App\Http\Requests\Api\Panel\V1\UserMediaStoreRequest;
use App\Http\Requests\Api\Panel\V1\UserMediaUpdateRequest;
use App\Http\Resources\Panel\V1\UserMediaResource;
use App\Models\Document;
use App\Models\User;
use App\Models\UserMedia;
use App\Http\Controllers\Controller;
use App\Models\UserMediaArchive;
use App\Notifications\FirebaseNotification;
use Http\Client\Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Notification;

class UserMediaController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', 3600);
        $this->middleware('auth:sanctum')->only(['store', 'update', 'destroy']);
        $this->middleware(["permission:$this->feature.edit"])->only(['store', 'update', 'destroy']);
        $this->middleware('ChangeAllFormat');
    }


    //create row in DB
    public function store(UserMediaStoreRequest $userMediaStoreRequest)
    {
        $mediaable = app(CategoryConstant::MODELS[$userMediaStoreRequest->category])->where('id', $userMediaStoreRequest->mediaable_id)->first();
        $document = Document::query()->where('id', $userMediaStoreRequest->document_id)->first();


        if ($mediaable->userMedias->contains('document_id', $document->id)) {
            return success_false([[__('This item already exists')]]);
        }


        //        $user_media_archive = new UserMediaArchive();
        //        $user_media_archive->document_id = $document->id;
        //        $mediaable->userMediasArchive()->save($user_media_archive);

        $user_media = new UserMedia();
        $user_media->document_id = $document->id;
        $mediaable->userMedias()->save($user_media);


        if ($userMediaStoreRequest->category == 'user') {
            $uId = $mediaable->id;
        } else {
            $uId = $mediaable->user_id;
        }
        $ticket_title = 'اختصاص مدرک جدید';
        $ticket_description = 'مدرک ' . '*' . $document->name . '*' . ' به شما اختصاص داده شده است.';
        $UserTokens = DB::table('personal_access_tokens')
            ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $uId])
            ->whereNotNull('notification_token')
            ->pluck('notification_token')
            ->toArray();
        if (!empty($UserTokens)) {
            Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
        }

        if (!empty($uId)) {
            $user = User::where(['id' => $uId])->first();
            if (!empty($user) && !empty($user->email)) {
                $email = new VisaPickMailSender;
                $email->SendByEmailAddresses([$user->email], 'document_assign');

            }
        }
        return success_true(new UserMediaResource($user_media), __('created successfully'));
    }


    //after upload media call update function to update query
    public function update(UserMediaUpdateRequest $userMediaUpdateRequest)
    {
        //        ini_set('memory_limit', '1G');
        //        ini_set('max_execution_time', 3600);
        //        if($userMediaUpdateRequest->id == 103249){
        //            dd($userMediaUpdateRequest->all());
        //        }
        //        dd(1);
        $user_media = UserMedia::query()->findOrFail($userMediaUpdateRequest->id);
        $prevFile = $user_media->file;
        // AT ANY TIME RUN UPDATE METHOD AS UserMedia  STORE IN 'DESCRIPTIONS' TABLE
        if ($userMediaUpdateRequest->status == 'rejected') {
            $user_media->createDescription($userMediaUpdateRequest->reject_note, $userMediaUpdateRequest->user_id);
            //            dd($userMediaUpdateRequest->user_id);
            //            $document = Document::query()->where(['id'=>$user_media->document_id])->first();
            //            $ticket_title = 'عدم تایید مدرک';
            //            $ticket_description = 'مدرک ' .  $document->name . ' تایید نشد.';
            //            $UserTokens = DB::table('personal_access_tokens')
            //                ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id'   => $userMediaUpdateRequest->user_id])
            //                ->whereNotNull('notification_token')
            //                ->pluck('notification_token')
            //                ->toArray();
            //            if(!empty($UserTokens)){
            //                Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
            //            }
        }

        //create copy
        if (!empty($user_media->file)) {
            $archive = new UserMediaArchive();
            $archive->document_id = $user_media->document_id;
            $archive->mediaable_type = $user_media->mediaable_type;
            $archive->mediaable_id = $user_media->mediaable_id;
            $archive->apply_id = $user_media->apply_id;
            $archive->file = $user_media->file;
            $archive->save();
        }

        if ($userMediaUpdateRequest->hasFile('file')) {
            $fileRequest = $userMediaUpdateRequest->file('file');
            //            $originalFileName = $fileRequest->getClientOriginalName();
            //            $extension = $fileRequest->getClientOriginalExtension();
            //            $uniqueFileName = uniqid() . '.' . $extension;
            $url = $fileRequest->store('uploads/'.date("Ym"), ['disk' => 'uploads']);
            //            $url = $fileRequest->storeAs('uploads/file', $uniqueFileName, ['disk' => 'uploads']);

        }

        $user_media->update([
                                'status' => $userMediaUpdateRequest->status ?: $user_media->status,
                                'reject_note' => $userMediaUpdateRequest->reject_note ?: $user_media->reject_note,
                                'file' => isset($url) && !empty($url) ? $url : $user_media->file,
                            ]);

        //        $user_media->update(MagicQuery(UserMedia::columns(), $userMediaUpdateRequest, collect($user_media)));

        //        dd($user_media);
        $document = Document::query()->where(['id' => $user_media->document_id])->first();
        $ticket_title = 'تغییر وضعیت مدرک';
        $ticket_description = 'وضعیت مدرک ' . $document->name . ' به ' . '*' . ($userMediaUpdateRequest->status ? __($userMediaUpdateRequest->status) : __($user_media->status)) . '*' . ' تغییر داده شد.';
        $UserTokens = DB::table('personal_access_tokens')
            ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $userMediaUpdateRequest->user_id])
            ->whereNotNull('notification_token')
            ->pluck('notification_token')
            ->toArray();
        if (!empty($UserTokens)) {
//            Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
        }

        $user_media->refresh();
        if ($userMediaUpdateRequest->has('file') && !empty($prevFile)) {
            //            $this->deleteFile($prevFile);
        }
        return success_true(new UserMediaResource($user_media), __('updated successfully'));
    }

    public function destroy(UserMediaDeleteRequest $userMediaDeleteRequest)
    {
        $user_media = UserMedia::query()->findOrFail($userMediaDeleteRequest->id);
        $user_media->delete();
        $this->deleteFile($user_media->file);
        return success_true(null, __('deleted successfully'));
    }

    private function deleteFile($path)
    {
        if (!empty($path) && Storage::disk('uploads')->exists($path)) {
            Storage::disk('uploads')->delete($path);
        }
    }

}
