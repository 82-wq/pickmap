<?php

namespace App\Http\Middleware;

use App\Constants\RoleConstant;
use App\Models\Apply;
use App\Models\EvaluatorFee;
use Closure;
use Illuminate\Support\Facades\Auth;

class CheckChunkApply
{
    protected $roles_filter_by_visa = [
        'executionAgent888' => [1, 7],
        'executionAgent888Limit' => [1],
        'executionAgent188' => [3],
        'executionAgent188&888' => [3, 1, 7],
        'executionAgentSkill' => [6, 9, 11, 17],
        'operatorSkill' => [6, 9, 11, 17,22,23],
        'executionTourist' => [15],
        'executionAgentSkill&operator' => [6, 9, 11, 17],
        'executionAgentStudent' => [8, 12, 10],
        'executionAgentStudent&operator' => [8, 12, 10],
        'operatorStudent' => [8, 12, 10, 24],
        'executionAgentSkill&Student' => [6, 9, 11, 8, 12, 10, 17],
        'operatorSponsership' => [16, 18, 19],
        'executionSponsership' => [16, 18, 19],
        'executionAgentSkillSponsership' => [6, 9, 11, 16, 18, 19],

    ];

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure                 $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

//        $roles = Auth::User()->getRoleNames()->toArray();
        $roles = auth()->user()->roles()->pluck('name')->toArray();

        if(in_array(RoleConstant::SUPER_ADMIN, $roles)
           || in_array('executionAgentSkill&Operator', $roles)
           || in_array('executionAgentStudent&Operator', $roles)
           || in_array('executionAgentStudent', $roles)
           || in_array('executionAgent', $roles)){
            $is_chunk_apply = false;
        }else{
            $is_chunk_apply = true;
        }

        $visasIDsByroles = [];
        foreach ($roles as $roleItem) {
            if (array_key_exists($roleItem, $this->roles_filter_by_visa)) {
                array_push($visasIDsByroles, $this->roles_filter_by_visa[$roleItem]);
            }
        }

        $visasIDs = [];
        if ($visasIDsByroles) {
            // Merge all arrays into one
            $visasIDs = array_merge(...$visasIDsByroles);
        }
        // Remove duplicates
        $visasIDs = array_unique($visasIDs);

        // Re-index the array
        $visasIDs = array_values($visasIDs);


//        $is_chunk_apply = in_array(RoleConstant::SUPER_ADMIN, $roles) ? false : true;
        $apply = Apply::query()->select('id', 'visa_id', 'user_id', 'status');

        $role = array_intersect(array_keys($this->roles_filter_by_visa), $roles);
        if (count($role) == 1) {
            $visa_ids = $this->roles_filter_by_visa[collect($role)->first()];
            $result = $apply->whereIn('visa_id', $visasIDs)->get();
        }
        elseif (in_array('operator', $roles)) {
            $apply_ids = Apply::where('operator_id', Auth::Id())->pluck('id')->toArray();
            $result = $apply->whereIn('id', $apply_ids)->get();
        }
        elseif (in_array('auditAgent', $roles)) {
            //$apply_ids = EvaluatorFee::where('audit_agent_id', Auth::Id())->pluck('apply_id')->toArray();
            $apply_ids = Apply::where('audit_agent_id', Auth::Id())->pluck('id')->toArray();
            $result = $apply->whereIn('id', $apply_ids)->get();
        }
        elseif (in_array('accountantAgent888', $roles)) {
            $result = $apply->where('accountant_id', 435)->get();
        }
        elseif (in_array('executionAgentSkill&operator', $roles)) {
            $apply_ids = Apply::whereIn('visa_id', $visasIDs)->pluck('id')->toArray();
            $result = $apply->whereIn('id', $apply_ids)->get();
        }
        elseif (in_array('executionSponsership', $roles)) {
            $apply_ids = Apply::whereIn('visa_id', $visasIDs)->pluck('id')->toArray();
            $result = $apply->whereIn('id', $apply_ids)->get();
        }
        elseif (in_array('executionAgentSkillSponsership', $roles)) {
            $apply_ids = Apply::whereIn('visa_id',$visasIDs)->pluck('id')->toArray();
            $result = $apply->whereIn('id', $apply_ids)->get();
        }
        else {
            $result = $apply->get();
        }


        $chunk_list_apply_all_ids = $result->pluck('id');
        $chunk_list_user_ids = $result->pluck('user_id');
        $chunk_list_apply_open_ids = $result->where('status', 'open')->pluck('id');
        $chunk_list_apply_close_ids = $result->where('status', 'close')->pluck('id');


        $request->merge([
            'is_chunk_apply'             => $is_chunk_apply,
            'chunk_list_apply_ids'       => collect(array_diff($chunk_list_apply_all_ids->toArray(), $chunk_list_apply_close_ids->toArray())),
            'chunk_list_user_ids'        => $chunk_list_user_ids,
            'chunk_list_apply_all_ids'   => $chunk_list_apply_all_ids,
            'chunk_list_apply_open_ids'  => $chunk_list_apply_open_ids,
            'chunk_list_apply_close_ids' => $chunk_list_apply_close_ids,
        ]);


        $response = $next($request);
//        $response->headers->set('X-Frame-Options', 'DENY');
//        $response->headers->set('X-XSS-Protection', '1; mode=block');
//        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'master-only');
//        $response->headers->set('X-Content-Type-Options', 'nosniff');
//        $response->headers->set('Referrer-Policy', 'no-referrer-when-downgrade');
//        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
//        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, post-check=0, pre-check=0');
//        $response->headers->set('Pragma', 'no-cache');
//        $response->headers->set('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
        return $response;
    }


    public function oldFunction()
    {
        //        $request->merge([
        //            'is_chunk_apply'       => $is_chunk_apply,
        //            'chunk_list_apply_ids' => $chunk_list_apply_ids,
        //            'chunk_list_visa_ids'  => $chunk_list_visa_ids,
        //            'chunk_list_user_ids'  => $chunk_list_user_ids
        //        ]);


        //
        //        elseif (in_array('executionAgent888', $roles)) {
        //            $apply = Apply::query()->select('id', 'user_id', 'visa_id')->whereIn('visa_id', [1, 4, 7])->get();
        //            $is_chunk_apply = TRUE;
        //            $chunk_list_visa_ids = $apply->pluck('visa_id');
        //            $chunk_list_user_ids = $apply->pluck('user_id');
        //            $chunk_list_apply_ids = $apply->pluck('id');
        //        }
        //        elseif (in_array('executionAgent888Limit', $roles)) {
        //            $apply = Apply::query()->select('id', 'user_id', 'visa_id')->whereIn('visa_id', [1, 4])->get();
        //            $is_chunk_apply = TRUE;
        //            $chunk_list_visa_ids = $apply->pluck('visa_id');
        //            $chunk_list_user_ids = $apply->pluck('user_id');
        //            $chunk_list_apply_ids = $apply->pluck('id');
        //        }
        //        elseif (in_array('executionAgent188', $roles)) {
        //            $apply = Apply::query()->select('id', 'user_id', 'visa_id')->whereIn('visa_id', [3])->get();
        //            $is_chunk_apply = TRUE;
        //            $chunk_list_visa_ids = $apply->pluck('visa_id');
        //            $chunk_list_user_ids = $apply->pluck('user_id');
        //            $chunk_list_apply_ids = $apply->pluck('id');
        //        }
        //        elseif (in_array('executionAgent188', $roles)) {
        //            $apply = Apply::query()->select('id', 'user_id', 'visa_id')->whereIn('visa_id', [3])->get();
        //            $is_chunk_apply = TRUE;
        //            $chunk_list_visa_ids = $apply->pluck('visa_id');
        //            $chunk_list_user_ids = $apply->pluck('user_id');
        //            $chunk_list_apply_ids = $apply->pluck('id');
        //        }
        //dd([
        //    'is_chunk_apply'       => $is_chunk_apply,
        //    'chunk_list_apply_ids' => $chunk_list_apply_ids,
        //    'chunk_list_visa_ids'  => $chunk_list_visa_ids,
        //    'chunk_list_user_ids'  => $chunk_list_user_ids
        //]);


        //Close Apply
    }
}
