<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Apply;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        $keyword = $request->get('text', '');
        $result = [];
        if (strlen($keyword) > 1) {
            $q = Apply::Filter($request);
            //        $q = User::query();
            $columns = ['email', 'mobile', 'national_code', 'passport_number'];
            $users = User::where(function (Builder $q) use ($keyword, $columns) {
                $q->orWhereRaw("concat(first_name, ' ', last_name) like '%$keyword%'")->orWhereRaw("concat(en_first_name, ' ', en_last_name) like '%$keyword%'");
                foreach ($columns as $column) {
                    $q->orWhere($column, 'like', "%{$keyword}%");
                }
            })->with('partner')->get();
            $users_ids = array_merge(collect(data_get($users, '*.partner'))->pluck('id')->toArray(), $users->pluck('id')->toArray());
            $q->whereIn('user_id', $users_ids);
            $all = $q->take(15)->get();

            foreach ($all as $value) {
                $url = route('applies.show', $value->id) . '?section=filenote&visa_id=' . $value->visa_id . '&user_id=' . $value->user_id . '&apply_id=' . $value->id . '&from_sec=topbarsearch';
                $result[] = [
                    'file_number'       => $value->file_number,
                    'visa_name'         => $value->visa->just_name,
                    'user_name'         => $value->user->full_name,
                    'user_id'           => $value->user->id,
                    'apply_id'          => $value->id,
                    'visa_id'           => $value->visa_id,
                    'avatar_url'        => $value->user->avatar_url,
                    'case_number'        => $value->case_number,
                    'show_case_number'        => $value->show_case_number,
                    'status'        => $value->status,
                    'status_badge'        => $this->makeSpan($value->status),
                    'full_partner_name' => !empty($value->user->partner) ? $value->user->partner->full_name : "",
                    'url'               => $url
                ];
            }
        }


        return $result;
    }

}
