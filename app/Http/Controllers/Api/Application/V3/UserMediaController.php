<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\UserMediaConstant;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Requests\Api\Application\V3\UserMedia\UpdateRequest;
use App\Http\Resources\Application\V3\CategoryWithUserMediaCollection;
use App\Http\Resources\Application\V3\UserMediaResource;
use App\Models\Apply;
use App\Models\User;
use App\Models\UserMedia;
use App\Models\UserMediaArchive;
use App\Models\UserNotifications;
use App\Notifications\FirebaseNotification;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class UserMediaController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'update']);
    }

    /**
     * @OA\Get(
     *     path="/api/v3/user-medias",
     *     security={ {"sanctum": {} }},
     *     summary="مشاهده لیست فایل های آپلود شده کاربر",
     *     tags={"user-medias","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="valid apply_id ",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="list user-medias",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $apply = Apply::where('id', $request->apply_id)->with([
                                                                  'apply_medias' => function ($q) {
                                                                      $q->with(['document.category', 'mediaable']);
                                                                  }
                                                              ])->first();
        return new CategoryWithUserMediaCollection($apply->apply_medias->groupBy(['document.category.id']));
    }

    /**
     * @OA\Post(
     *     path="/api/v3/user-medias/{user_media_id}",
     *     security={ {"sanctum": {} }},
     *     summary="آپلود فایل",
     *     tags={"user-medias","all"},
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  @OA\Property(
     *                      property="file",
     *                      type="array",
     *                      @OA\Items(type="string", format="binary")
     *                  )
     *              )
     *          )
     *      ),
     *     @OA\Parameter(
     *       name="_method",
     *       example="PATCH",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string"),
     *      ),
     *     @OA\Parameter(
     *       name="user_media_id",
     *       description="valid user_media_id in user_medias table for current user",
     *       example=11433,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="user_id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string"),
     *      ),
     *     @OA\Parameter(
     *       name="country_id",
     *       example=29,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string"),
     *      ),
     *     @OA\Parameter(
     *       name="status",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",enum={"accepted","rejected"},default="rejected"),
     *      ),
     *   @OA\Parameter(
     *       name="reject_note",
     *       example="sample content...",
     *       description="required if status == rejected",
     *       in="query",
     *       @OA\Schema(type="string")
     *       ),
     *     @OA\Response(
     *         response=200,
     *         description="update citizenship successfully",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     */
    public function update(UpdateRequest $updateRequest)
    {
        $userMedia = UserMedia::query()->findOrFail($updateRequest->id);
        //UserMediaConstant::STATUS_accepted_send_translation
        if(in_array($userMedia->status,[UserMediaConstant::STATUS_ACCEPTED])){
            return success_false(['error'=>['مدرک شما تایید شده و قابل بارگذاری مجدد نمیباشد']]);
        }
        $prevFile = $userMedia->file;
        if ($updateRequest->has('file') && !empty($prevFile)) {
            $archive = new UserMediaArchive();
            $archive->document_id = $userMedia->document_id;
            $archive->mediaable_type = $userMedia->mediaable_type;
            $archive->mediaable_id = $userMedia->mediaable_id;
            $archive->apply_id = $userMedia->apply_id;
            $archive->file = $prevFile;
            $archive->save();
        }

        $userMedia->update(MagicQuery(UserMedia::columns(), $updateRequest, collect($userMedia)));
        $userMedia->refresh();
        //if ($updateRequest->has('file') && !empty($prevFile))
        //        if (($updateRequest->has('file') || ($updateRequest->is_web && $updateRequest->file) ) && !empty($prevFile))
        //        {
        //            Storage::disk('uploads')->delete($prevFile);
        //        }

        $data = UserMedia::query()->where(['id' => $updateRequest->id])->with(['document', 'mediaable'])->first();
//        return $data;
        if ($data) {
            if ($data->mediaable_type == 'App\\Models\\User') {
                $uId = $data->mediaable->id;
            } else {
                $uId = $data->mediaable->user_id;
            }
            if(!empty($uId)){
                $userData = User::query()->where(['id' => $uId])->firstOrFail();
                if ($userData) {
                    $user_notification_title = $userData->full_name;
                    $user_notification_description = 'آپلود' . ' ' . (!empty($data->document) ? $data->document->name : 'مدرک جدید');
                    $user_notification_url = url('/') . '/users-v2/' . $uId . '/edit?user_id=' . $uId;

                    //find operator user_ids
                    $user_ids = Apply::query()->where(['user_id' => $uId])->pluck('operator_id')->toArray();
                    if (!empty($user_ids)) {
                        VisaPickWebPushNotification::Push($user_notification_title, $user_notification_description, $user_notification_url, $user_ids);
                        foreach ($user_ids as $uuid) {
                            if(!empty($uuid)){
                                UserNotifications::query()->insert(
                                    [
                                        'user_id' => $uuid,
                                        'title' => $user_notification_title,
                                        'content' => $user_notification_description,
                                        'link' => $user_notification_url,
                                    ]
                                );
                            }
                        }
                    }
                }
            }
        }

        return new UserMediaResource($userMedia);
    }

}
