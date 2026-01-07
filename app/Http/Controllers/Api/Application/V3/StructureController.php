<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Structure\ListRequest;
use App\Http\Requests\Api\Application\V3\Structure\StoreRequest;
use App\Http\Resources\Application\V3\MissionOrFormCollection;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Constants\FormConstant;
use Illuminate\Http\Response;
use App\Models\UserStructure;
use Illuminate\Http\Request;
use App\Models\Structure;
use Carbon\Carbon;


class StructureController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    /**
     * @OA\Get(
     *     path="/api/v3/structure",
     *     security={ {"sanctum": {} }},
     *     summary="",
     *     tags={"structure","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="valid apply_id ",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="group_id",
     *       description="valid group_id ",
     *       example=4,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="parent_id",
     *       description="valid parent_id ",
     *       example=0,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="list structures",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     * @return MissionOrFormCollection
     *
     * Do you think the junior programmer has the ability to understand such code?😁
     */
    public function index(ListRequest $request)
    {

        $apply_id = $request->apply_id;
        $user_id = Auth::id();
        $structure = Structure::where([
            'for' => 'client',
            'group_id' => $request->group_id,
            'parent_id' => $request->parent_id
        ])->with([
            'mission',
            'form',
            'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
            },
            'childrenClient' => function (HasMany $q3) use ($apply_id, $user_id) {
                $q3->with([
                    'mission',
                    'form',
                    'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                        $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
                    },
                    'childrenClient' => function (HasMany $q3) use ($apply_id, $user_id) {
                        $q3->with([
                            'form',
                            'amount' => function (HasOne $q4) use ($apply_id, $user_id) {
                                $q4->where('apply_id', $apply_id)->where('user_id', $user_id);
                            }
                        ])->orderBy('position', 'ASC');
                    }
                ])->orderBy('position', 'ASC');
            }
        ])->orderBy('position', 'ASC')->get();
        return (new MissionOrFormCollection($structure))->LangInfo($request->lang);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/structure",
     *     security={ {"sanctum": {} }},
     *     summary="",
     *     tags={"structure","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="valid apply_id ",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="group_id",
     *       description="valid group_id in apply_group table that has relation with user applies",
     *       example=4,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="mission_id",
     *       description="<p dir='rtl'>
    این  آیدی جدول structure هست
    باید دقت شود که آیدی که در این جا وارد میشود ستون parrent_id آن مخالف عدد 0 باشد و group_id  آن برابر group_id ارسالی باشد
    </p>",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  @OA\Property(
     *                      property="form[]",
     *                      type="array",
     *                      @OA\Items(type="string", format="binary")
     *                  )
     *              )
     *          )
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="list structures",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     * @param Request $request
     *
     * @return Response
     * Meysam Karimi :
     * Junior programmers of the future, even read the solved problem, it will be difficult for you to understand, let alone type in such codes.😁
     * Alireza Salehi :
     * A real idiot wrote this code, never touch it, I didn't understand what he wrote 😡
     */
    public function store(StoreRequest $request)
    {
        $result = [];
        $apply_id = $request->apply_id;
        $user_id = Auth::id();
//        DB::table('test')->insert(['content'=>(string) $request->form]);
//        return $request;
        $data = $request->form;
        $structure = Structure::where(['id' => $request->mission_id])->with([
            'childrenClient' => function ($q) use ($user_id, $apply_id) {
                $q->with([
                    'form',
                    'amount' => function ($q2) use ($user_id, $apply_id) {
                        $q2->where(['user_id' => $user_id, 'apply_id' => $apply_id]);
                    }
                ]);
            }
        ])->first();

        if (empty($data)) {
            return success_false(['form' => [__("The form must have at least one item")]]);
        } elseif (empty($structure->childrenClient[0])) {
            return success_false(['mission_id' => [__("The mission has no form")]]);
        } else {
            foreach ($structure->childrenClient as $mission) {
                $form = $mission->form;
                $amount = $mission->amount;
                $finalValueShow = Null;
                $is_save = Null;
                $status = Null;
                $error = Null;
                $created_at = Null;
                $validation_errors = [];

                if (array_key_exists($mission->id, $data)) {
                    $value = $data[$mission->id];
                    $type = !is_string($value) ? 'file' : 'string';
//                    return $type;
                    $validation = $this->validation($type, $value, $form);
                    if (!empty($mission->amount) && $mission->amount['status'] == 'accepted') {
                        $validation_errors = [__('Confirmed item cannot be resended')];
                        $is_save = false;
                        if ($form->type == 'file') {
                            $finalValueShow = url('/') . '/' . $amount->value;
                        } else {
                            $finalValueShow = $amount->value;
                        }

                        // Amount Value
                        $status = $amount->status;

                        // Amount Note
                        $error = $amount->note;

                        // Amount Created At
                        $created_at = changeDateFormat($amount->created_at, 'Y-m-d H:i a');
                    } elseif ($validation['error_count']) {
                        $validation_errors = $validation['errors'];
                        $is_save = false;
                    } else {
                        if (!empty($mission->amount) && $type == 'file') {
                            Storage::disk('uploads')->delete($mission->amount->value);
                        }

                        $status = $mission->automatic_confirmation ? 'accepted' : 'waiting';
                        $created_at = changeDateFormat(Carbon::now(), 'Y-m-d H:i a');
                        if ($type == 'file') {
                            $finalValue = $value->store('uploads/document', ['disk' => 'uploads']);
                            $finalValueShow = url('/') . '/' . $finalValue;
                        } else {
                            // if from flutter web app is sending file as string
                            $req = is_array($request->form) ? $request->form[$mission->id] : $request->form;
                            if ($request->is_web && !is_string($req)) {
                                $finalValue = $req->store('uploads/document', ['disk' => 'uploads']);
                                $finalValueShow = url('/') . '/' . $finalValue;
                            } else {
                                $finalValue = $value;
                                $finalValueShow = $finalValue;
                            }
                        }

                        UserStructure::query()->updateOrCreate([
                            'apply_id' => $request->apply_id,
                            'user_id' => Auth::id(),
                            'structure_id' => $mission->id,
                        ], [
                            'value' => $finalValue,
                            'status' => $status,
                            'note' => NULL,
                            'created_id' => Auth::id(),
                            'updated_id' => NULL
                        ]);
                        $is_save = true;
                    }
                } elseif (!empty($amount)) {
                    // Amount Value
                    if ($form->type == 'file') {
                        $finalValueShow = url('/') . '/' . $amount->value;
                    } else {
                        $finalValueShow = $amount->value;
                    }

                    // Amount Value
                    $status = $amount->status;

                    // Amount Note
                    $error = $amount->note;

                    // Amount Created At
                    $created_at = changeDateFormat($amount->created_at, 'Y-m-d H:i a');
                }
                $result[] = [
                    'id' => $mission->id,
                    'type' => $form->type,
                    'full_label' => $form->full_label,
                    'full_content' => $form->full_content,
                    'options' => $form->options_json,
                    'form_field_json' => $form->form_field_json,
                    'value' => $finalValueShow,
                    'status' => $status,
                    'errors' => $error,
                    'created_at' => $created_at,
                    'is_save' => $is_save,
                    'validation_errors' => $validation_errors,

                ];
            }
            return success_true($result);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return void
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     *
     * @return void
     */
    public function update(Request $request, $id)
    {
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
        //
    }

    private function validation($type, $value, $form)
    {
        $other = [];
        $errors = [];
        $validations = $form->form_field_json;
        if ($type == 'file') {
            if ($form->type == $type) {

                // check size file validation
                $size = $value->getSize();
                $maxSize = !empty($validations['max_size']) ? $validations['max_size'] : 5100000;
                if ($size > $maxSize) {
                    array_push($errors, __('File size is incorrect'));
                }

                // check extension file validation
                $extension = $value->extension();
                $allExtension = array_merge(FormConstant::FORMAT_FILE_VIDEO_FORMAT, FormConstant::FORMAT_FILE_IMAGE_FORMAT, FormConstant::FORMAT_FILE_AUDIO_FORMAT, FormConstant::FORMAT_FILE_DOCUMENT_FORMAT);
                $extensionArray = !empty($validations['format']) ? $validations['format'] : $allExtension;
                if (!in_array($extension, $extensionArray)) {
                    array_push($errors, __('File format is incorrect'));
                }
            } else {
                $errors[] = __('The form type is not the file');
            }
        } else {
            if (!empty($form->form_field_json["input_type"]) && $form->form_field_json["input_type"] == $type) {
                // check min_length & max_length validation
                $max_length = !empty($validations['max_length']) ? $validations['max_length'] : 2000;
                $min_length = !empty($validations['min_length']) ? $validations['min_length'] : 1;
                if (strlen($value) <= $min_length && strlen($value) >= $max_length) {
                    array_push($errors, __('The number of characters is incorrect'));
                }

                // check email validation
                $input_type = !empty($validations['input_type']) ? $validations['input_type'] : 'string';
                if ($input_type == 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    array_push($errors, __('Email format is invalid'));
                }

                //check phone validation
                //            if ($input_type == 'phone' && !filter_var($value, FILTER_VALIDATE_EMAIL)){
                //                array_push($errors,__('Email format is invalid'));
                //            }
            }
        }
        return ['error_count' => count($errors), 'errors' => $errors];
    }


}
