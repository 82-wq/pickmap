<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\ApplyConstant;
use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\VisaPickMailSender;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Resources\Panel\V3\TicketMessageResource;
use App\Http\Resources\Panel\V3\TicketResource;
use App\Http\Requests\Api\Panel\V3\Ticket\StoreRequest;
use App\Models\Apply;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\User;
use App\Notifications\FirebaseNotification;
use Carbon\Carbon;
use Http\Client\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Notification;
use function Clue\StreamFilter\fun;
use function Symfony\Component\Translation\t;

class TicketController extends Controller
{

    protected $feature = 'tickets';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }


    public function index(Request $request)
    {
        $userId = $request->get('operator_selected', Auth::id());
        if ($request->has('topbar-counter') && $request->get('topbar-counter') == 1) {
            return $this->counTicketMessagesByUserId();
        }
        if ($request->has('is_apply_section') && $request->get('is_apply_section') == 1) {
            return $this->TicketListInApply($request);
        }
        if ($request->has('is_pin') && $request->get('is_pin') == 1) {
            //id تیکت های pin شده
            return $this->findTicketIdsPin($userId, $request);
        }
        if ($request->has('user_id_have_message_in_tickets')) {
            //id تیکت های pin شده
            return $this->findTicketIdsUserIdHaveMessageIn($request->get('user_id_have_message_in_tickets'), $request);
        }
        $user_roles = User::where(['id' => $userId])->first()->roles->pluck('name')->toArray();
        //ticket array user assign
        $ticketAssignIDs = $this->FindTicketAssignToUser($userId);
        //find user role
        $role = $this->findUserRole($user_roles);
        //find department access
        $department = $this->findTicketDepartment($role);
        //check filter by operator || all
        $is_filter_by_operator = $this->isFilterByOperator($role);

        $apply_status = $request->get('apply_status', 'in_progress');

        $tickets = Ticket::Filter($request);
        if (!empty($request->get('search'))) {
            //            if($request->has('search_in') && $request->get('search_in') == 'messages') {
            $tickets = Ticket::Filter($request)
                ->where('subject', 'like', '%' . $request->get('search') . '%')
                ->orWhereHas('messages', function (Builder $query) use ($request) {
                    return $query
                        ->whereNull('deleted_at')
                        ->where('content', 'LIKE', '%' . $request->get('search') . '%');
                });
            //            }else{
            //                $tickets = Ticket::WhereLike($request->get('search'));
            //            }
        }

        if ($role == 'ticketAll') {
            if ($request->get('department') && !empty($request->get('department'))) {
                $tickets->where(['department' => $request->get('department')]);
            }
            if ($request->get('apply_status') && !empty($request->get('apply_status'))) {
                $tickets->whereHas('apply', function ($query) use ($request) {
                    return $query->where('status', $request->get('apply_status'));
                });
            }
        } elseif ($role == 'ticketFinancialAll') {
            $ticketIds = $this->findTicketIdsByDepartment(TicketConstant::Department_Financial);
            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
            if ($request->get('apply_status') && !empty($request->get('apply_status'))) {
                $tickets->whereHas('apply', function ($query) use ($request) {
                    return $query->where('status', $request->get('apply_status'));
                });
            }
        } elseif ($role == 'picktalk') {
            $ticketIds = $this->findTicketIdsByDepartment(TicketConstant::Department_languages_academy);
            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
            if ($request->get('apply_status') && !empty($request->get('apply_status'))) {
                $tickets->whereHas('apply', function ($query) use ($request) {
                    return $query->where('status', $request->get('apply_status'));
                });
            }
        } elseif ($role == 'ticketExecutiveAll') {
            $ticketIds = $this->findTicketIdsByDepartment(TicketConstant::Department_Executive);
            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
            if ($request->get('apply_status') && !empty($request->get('apply_status'))) {
                $tickets->whereHas('apply', function ($query) use ($request) {
                    return $query->where('status', $request->get('apply_status'));
                });
            }
        } elseif ($role == 'ticketSkillAll') {
            //            $applyIds = $this->ArrayAppliesByVisaIds([6,9,11,8,12,10,17],$request->get('apply_status'));
            //            $ticketIds = $this->findTicketIdsByApplyIds($applyIds);
            //            $chunks = array_chunk(array_merge($ticketAssignIDs, $ticketIds), 500);
            //            return $chunks;

            if ($request->get('department') && !empty($request->get('department'))) {
                $tickets = $tickets->where(['department' => $request->get('department',TicketConstant::Department_Executive)]);
            }
            //            $tickets->where(function ($query) use ($chunks) {
            //                foreach ($chunks as $chunk) {
            //                    $query->orWhereIn('id', $chunk);
            //                }
            //            });
            $tickets->whereHas('apply', function ($query) use ($request) {
                return $query->whereIn('visa_id', [6, 9, 11, 8, 12, 10, 17,27])
                    ->where('status', $request->get('apply_status') ? $request->get('apply_status') : 'in_progress');
            });
            //            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
        } elseif ($role == 'ticketSkillByOperator') {
            $applyIds = $this->ArrayAppliesByVisaIdsAndOperator([6,9,27], $userId);
            $ticketIds = $this->findTicketIdsByApplyIds($applyIds);
//            $iddd=array_merge($ticketAssignIDs, $ticketIds);
//            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
            if ($request->get('department') && !empty($request->get('department'))) {
                $tickets = $tickets->where(['department' => $request->get('department',TicketConstant::Department_Executive)]);
            }
            $tickets = $tickets->whereHas('apply', function ($query) use ($request,$userId) {
                return $query->whereIn('visa_id', [6,9,27])
                    ->where('operator_id', $userId)
                    ->where('status', $request->get('apply_status') ? $request->get('apply_status') : 'in_progress');
            });
            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
        } elseif ($role == 'ticketStudentAll') {
            $applyIds = $this->ArrayAppliesByVisaId(8);
            $ticketIds = $this->findTicketIdsByApplyIds($applyIds);
            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));

        } elseif ($role == 'ticketStudentByOperator') {
            $applyIds = $this->ArrayAppliesByVisaIdAndOperator(8, $userId);
            $ticketIds = $this->findTicketIdsByApplyIds($applyIds);
            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
        } elseif ($role == 'ticketSponsershipAll') {
            $applyIds = $this->ArrayAppliesByVisaIds([16, 18, 19], $request->get('apply_status', 'in_progress'));
            $ticketIds = $this->findTicketIdsByApplyIds($applyIds);
            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
        } elseif ($role == 'ticketSponsershipByOperator') {
            $applyIds = $this->ArrayAppliesByVisaIdsAndOperator([16, 18, 19], $userId);
            $ticketIds = $this->findTicketIdsByApplyIds($applyIds);
            $tickets = $tickets->whereIn('id', array_merge($ticketAssignIDs, $ticketIds));
        } else {
            $tickets = $tickets->where(['id' => -1]);
        }

        if ($request->has('is_pin') && !empty($request->get('is_pin'))) {
            $tickets = $tickets->with(
                [
                    'assign' => function ($query) use ($request) {
                        $query->where('is_pin', $request->is_pin);
                    }
                ]);
        }
        if ($request->has('visa_id') || $request->has('label_id')) {
            $tickets = $tickets->whereHas('apply', function ($query) use ($request) {
                if ($request->has('visa_id') && !empty($request->get('visa_id'))) {
                    $query->where('visa_id', $request->visa_id);
                }
                if ($request->has('label_id') && !empty($request->get('label_id'))) {
                    $query->where('label_id', $request->label_id);
                }
            });
        }

        if ($request->has('operator_id') && !empty($request->get('operator_id'))) {
            $tickets = $tickets->whereHas('apply', function ($query) use ($request) {
                if ($request->has('operator_id') && !empty($request->get('operator_id'))) {
                    $query->where('operator_id', $request->operator_id);
                }
            });
        }

        $tickets = $tickets->whereNull('deleted_at');
        $tickets = $tickets->withCount('messagesUnReadForClient');
        $tickets = $tickets->orderByRaw("FIELD(status, 'waiting', 'answered', 'closed')");
        $tickets = $tickets->orderBy('updated_at', $request->get('order_by', 'DESC'));
        $tickets = $tickets->paginate($request->get('limit', 10));

        return TicketResource::collection($tickets);
    }

    private function findTicketIdsPin($userId, $request)
    {
        $ticketIds = TicketAssign::query()->where(['to_user_id' => $userId, 'is_pin' => 1])->pluck('ticket_id')->toArray();
        $tickets = Ticket::query()->whereIn('id', $ticketIds);
        $tickets = $tickets->whereNull('deleted_at');
        $tickets = $tickets->withCount('messagesUnReadForClient');
        $tickets = $tickets->orderByRaw("FIELD(status, 'waiting', 'answered', 'closed')");
        $tickets = $tickets->orderBy('updated_at', $request->get('order_by', 'DESC'));
        $tickets = $tickets->paginate($request->get('limit', 10));
        return TicketResource::collection($tickets);
    }

    private function findTicketIdsUserIdHaveMessageIn($userId, $request)
    {
        $ticketIds = TicketMessage::query();
        $ticketIds = $ticketIds->where(['user_id' => $userId])->whereNull('deleted_at')->pluck('ticket_id')->toArray();
        $tickets = Ticket::query()->whereIn('id', $ticketIds);
        $tickets = $tickets->whereNull('deleted_at');
        $tickets = $tickets->withCount('messagesUnReadForClient');
        if ($request->has("status") && !empty($request->get('status'))) {
            $tickets = $tickets->where('status', $request->get('status'));
        } else {
            $tickets = $tickets->orderByRaw("FIELD(status, 'waiting', 'answered', 'closed')");
        }
        $tickets = $tickets->orderBy('updated_at', $request->get('order_by', 'DESC'));
        $tickets = $tickets->paginate($request->get('limit', 10));
        return TicketResource::collection($tickets);
    }

    private function TicketListInApply($request)
    {
        $tickets = Ticket::Filter($request);
        if (!empty($request->get('search'))) {
            $tickets = Ticket::WhereLike($request->get('search'));
        }
        $tickets = $tickets->whereNull('deleted_at');
        $tickets = $tickets->withCount('messagesUnReadForClient');
        $tickets = $tickets->orderByRaw("FIELD(status, 'waiting', 'answered', 'closed')");
        $tickets = $tickets->orderBy('updated_at', $request->get('order_by', 'DESC'));
        $tickets = $tickets->paginate($request->get('limit', 10));
        return TicketResource::collection($tickets);
    }

    private function findTicketIdsByDepartment($department)
    {
        $ticketIds = Ticket::query()->whereNull('deleted_at')->where('department', $department)->pluck('id')->toArray();
        return $ticketIds;
    }

    private function findTicketIdsByApplyIds($apply_ids)
    {
        $ticketIds = Ticket::query()->whereNull('deleted_at')->whereIn('apply_id', $apply_ids)->pluck('id')->toArray();
        return $ticketIds;
    }

    private function FindTicketAssignToUser($user_id)
    {
        $ids = TicketAssign::query()->where(['to_user_id' => $user_id])->pluck('ticket_id')->toArray();
        return $ids;
    }

    private function findUserRole($user_roles)
    {
        // تمام تیکت ها
        if (in_array('superAdmin', $user_roles)) return 'ticketAll';
        // تمام تیکت ها
        if (in_array('ticketAll', $user_roles)) return 'ticketAll';
        // تمام تیکت های مالی
        if (in_array('ticketFinancialAll', $user_roles)) return 'ticketFinancialAll';
        // تمام تیکت های اجرایی
        if (in_array('ticketExecutiveAll', $user_roles)) return 'ticketExecutiveAll';
        // تمام تیکت های پروندهای اسکیل
        if (in_array('ticketSkillAll', $user_roles)) return 'ticketSkillAll';
        // تیکت های پرونده های اسکیل فقط کارشناس
        if (in_array('ticketSkillByOperator', $user_roles)) return 'ticketSkillByOperator';
        // تمام تیکت های پروندهی تحصیلی
        if (in_array('ticketStudentAll', $user_roles)) return 'ticketStudentAll';
        // تیکت های پرونده های تحصیلی فقط کارشناس
        if (in_array('ticketStudentByOperator', $user_roles)) return 'ticketStudentByOperator';
        // فقط بچه های اکادمی زبان
        if (in_array('picktalk', $user_roles)) return 'picktalk';

        return null;
    }

    private function findTicketDepartment($role)
    {
        if ($role == 'ticketAll') return null;
        if ($role == 'ticketFinancialAll') return TicketConstant::Department_Financial;
        if ($role == 'ticketExecutiveAll') return TicketConstant::Department_Executive;
        if ($role == 'ticketSkillAll') return TicketConstant::Department_Executive;
        if ($role == 'ticketSkillByOperator') return TicketConstant::Department_Executive;
        if ($role == 'ticketStudentAll') return TicketConstant::Department_Executive;
        if ($role == 'ticketStudentByOperator') return TicketConstant::Department_Executive;
        return null;
    }

    private function isFilterByOperator($role)
    {
        if ($role == 'ticketSkillByOperator' || $role == 'ticketStudentByOperator')
            return true;
        return false;
    }

    private function ArrayAppliesByVisaId($visaId)
    {
        return Apply::query()->where(['visa_id' => $visaId])->pluck('id')->toArray();
    }

    private function ArrayAppliesByVisaIds($visaIds, $apply_status = 'in_progress')
    {
        //  ->where(['status' => ApplyConstant::Status_In_progress])
        // برای حسین تعداد رکوردا زیاد بود فعلا گذاشتمن تا بعدم برطرف کنم
        return Apply::query()
            ->where(['status' => $apply_status])
            ->whereIn('visa_id', $visaIds)
            ->pluck('id')->toArray();
    }

    private function ArrayAppliesByVisaIdAndOperator($visaId, $operatorId)
    {
        return Apply::query()
            ->where(['visa_id' => $visaId, 'operator_id' => $operatorId])
            ->pluck('id')
            ->toArray();
    }

    private function ArrayAppliesByVisaIdsAndOperator($visaIds, $operatorId)
    {
        return Apply::query()->where(['operator_id' => $operatorId])->whereIn('visa_id', $visaIds)->pluck('id')->toArray();
    }

    public function show($id, Request $request)
    {
        $ticket = Ticket::query()->where(['id' => $id])->whereNull('deleted_at')->firstOrFail();
        $ticket_messages = TicketMessage::query()
            ->whereNull('deleted_at')
            ->where(['ticket_id' => $id])
            ->with(['user', 'files'])
            ->orderBy('id', 'DESC')
            ->get();
        TicketMessage::query()
            ->whereNull('deleted_at')
            ->where(['ticket_id' => $id, 'role' => TicketConstant::TicketMessageRole_Client])
            ->update(['is_read' => 1]);
        return TicketMessageResource::collection($ticket_messages);
    }

    public function store(StoreRequest $request)
    {
        $apply = Apply::query()->where(['id' => $request->get('apply_id')])->first();
        if ($apply) {
            $apply_time_label_id = $apply->label_id;
            $apply_time_operator_id = $apply->operator_id;
        } else {
            $apply_time_label_id = null;
            $apply_time_operator_id = null;
        }
        $ticket = Ticket::query()->insertGetId(
            [
                'user_id' => $request->get('user_id'),
                'apply_id' => $request->get('apply_id'),
                'subject' => $request->get('subject'),
                'department' => $request->get('department'),
                'priority' => $request->get('priority'),
                'status' => TicketConstant::Status_Answered,
                'ticket_number' => date('YmdHms') . rand(11111, 99999),
                'apply_time_label_id_start_ticket' => $apply_time_label_id,
                'apply_time_operator_id_start_ticket' => $apply_time_operator_id,
                'creator_id' => auth()->id(),
            ]
        );
        $saveTicketMessage = TicketMessage::query()->insertGetId(
            [
                'ticket_id' => $ticket,
                'user_id' => auth()->id(),
                'role' => TicketConstant::TicketMessageRole_Support,
                //                'type' => TicketConstant::TicketMessageType_Text,
                'content' => FixFroalaEditorContent($request->get('content')),
                'is_read' => 0,
                'is_sent_alert' => 0,
            ]
        );
        TicketAssign::query()->insert(
            [
                'from_user_id' => auth()->id(),
                'to_user_id' => auth()->id(),
                'ticket_id' => $ticket,
                'is_archive' => 0,
                'is_notif_avalible' => 1,
            ]
        );

        //        $ticket = Ticket::query()->where(['id' => $ticket])->first();
        //        $ticket_title = 'تیکت جدید';
        //        $ticket_description = 'شماره: ' . $ticket->ticket_number;
        //        $ticket_description .= '  ' . FixFroalaEditorContent($request->get('content'));
        //        $ticket_url = $ticket->url;
        //        $user_ids = TicketAssign::query()
        //            ->where(['ticket_id' => $ticket->id, 'is_archive' => 0, 'is_notif_avalible' => 1])
        //            ->pluck('to_user_id')->toArray();
        //        $user_ids = array_diff($user_ids, [auth()->user()->id]);
        //        VisaPickWebPushNotification::Push($ticket_title, $ticket_description, $ticket_url, $user_ids);
        //
        //        $UserTokens = DB::table('personal_access_tokens')
        //            ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $ticket->user_id])
        //            ->whereNotNull('notification_token')
        //            ->pluck('notification_token')
        //            ->toArray();
        //        if (!empty($UserTokens)) {
        //            Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
        //        }
        //
        //        $user = User::query()->where(['id' => $request->get('user_id')])->first();
        //        if ($user) {
        //            $mobile = $user->mobile;
        //            $userId = $user->id;
        //            if ($mobile) {
        //                $FarazSMS = new FarazSMS;
        //                $FarazSMS->SendByPattern(
        //                    [$mobile],
        //                    'CreateTicket',
        //                    ['user_name' => (string)$user->first_name]
        //                );
        //            }
        //            if(!empty($user->email)){
        //                $email = new VisaPickMailSender;
        //                $email->SendByEmailAddresses([$user->email],'ticket',['ticket_number'=>$ticket->ticket_number]);
        //            }
        //        }
        return success_true('Create', __("Ticket Created Successfully"));
    }

    public function update($id, Request $request)
    {
        $ticket = Ticket::query()->where(['id' => $id])->firstOrFail();
        if ($request->get('type') == "status") {
            if ($request->get('status') == TicketConstant::Status_Closed) {
                $apply = Apply::query()->where(['id' => $ticket->apply_id])->first();
                $apply_time_label_id = null;
                $apply_time_operator_id = null;
                if ($apply) {
                    $apply_time_label_id = $apply->label_id;
                    $apply_time_operator_id = $apply->operator_id;
                }
                $ticket->update(
                    [
                        'status' => $request->get('status'),
                        'apply_time_label_id_end_ticket' => $apply_time_label_id,
                        'apply_time_operator_id_end_ticket' => $apply_time_operator_id,
                    ]
                );
            } else {
                $ticket->update(
                    [
                        'status' => $request->get('status')
                    ]
                );
            }

        } elseif ($request->get('type') == "is_archive") {
            $ticketAssign = TicketAssign::query()->where(
                [
                    'ticket_id' => $id,
                    'to_user_id' => auth()->user()->id
                ]
            )->firstOrFail();
            $ticketAssign->is_archive = $request->get('is_archive');
            $ticketAssign->save();
        } elseif ($request->get('type') == "is_pin") {
            $ticketAssign = TicketAssign::query()->where(
                [
                    'ticket_id' => $id,
                    'to_user_id' => auth()->user()->id
                ]
            )->firstOrFail();
            $ticketAssign->is_pin = $request->get('is_pin');
            $ticketAssign->save();
        } elseif ($request->get('type') == "is_notif_avalible") {
            $ticketAssign = TicketAssign::query()->where(
                [
                    'ticket_id' => $id,
                    'to_user_id' => auth()->user()->id
                ]
            )->firstOrFail();
            $ticketAssign->is_notif_avalible = $request->get('is_notif_avalible');
            $ticketAssign->save();
        } else if ($request->get('type') == "client_can_send_file") {
            $ticket->update(
                [
                    'client_can_send_file' => $request->get('client_can_send_file')
                ]
            );
        }
        $ticket->refresh();
        return success_true(new TicketResource($ticket), __("Update successfully"));

    }


    private function counTicketMessagesByUserId()
    {
        $userID = Auth::id();

        $user_roles = User::where(['id' => $userID])->first()->roles->pluck('name')->toArray();
        $role = $this->findUserRole($user_roles);
        //find department access
        $department = $this->findTicketDepartment($role);

        //find apply ids
        $applyIDs = Apply::query()->where(['operator_id' => $userID])->pluck('id')->toArray();

        $ticketByApplyId = Ticket::query()
            ->where(['department' => $department])
            ->whereNull('deleted_at')
            ->whereIn('apply_id', $applyIDs)
            ->pluck('id')
            ->toArray();

        $ticketIDS = TicketAssign::query()->where(['to_user_id' => $userID])->pluck('ticket_id')->toArray();
        //find ticket user assign from ticket_assign.to_user_id
        $ticketIdsList = array_unique(array_merge($ticketByApplyId, $ticketIDS));
        if (!empty($ticketIdsList)) {
            $ticketMessages = TicketMessage::query()
                ->whereNull('deleted_at')
                ->whereIn('ticket_id', $ticketIdsList)
                ->where(['is_read' => 0, 'role' => TicketConstant::TicketMessageRole_Client])
                ->count();
            $ticketMessagesList = null;
            $ticketMessagesList = TicketMessage::query()
                ->whereNull('deleted_at')
                ->whereIn('ticket_id', $ticketIdsList)
                ->where(['is_read' => 0, 'role' => TicketConstant::TicketMessageRole_Client])
                ->get();

        } else {
            $ticketMessages = 0;
            $ticketMessagesList = null;
        }

        return success_true([
                                'count' => $ticketMessages,
                                'list' => !empty($ticketMessagesList) ? TicketMessageResource::collection($ticketMessagesList) : null,
                            ]);
    }

    public function destroy($id, Request $request)
    {
        $user_roles = User::where(['id' => Auth::id()])->first()->roles->pluck('name')->toArray();
        if (in_array('superAdmin', $user_roles)) {
            Ticket::query()->where(['id' => $id])->first()->update(['deleted_at' => Carbon::now()]);
            TicketMessage::query()->where(['ticket_id' => $id])->update(['deleted_at' => Carbon::now()]);
            return success_true(true, __("Delete successfully"));
        }
        return success_false(true, __("Access Denied"));
    }

}
