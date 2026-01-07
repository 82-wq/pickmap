<?php

namespace App\Http\Controllers\Panel;
use App\Exports\UserExport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;


class UserExportController extends Controller
{

    public function index(Request $request)
    {
        return view('panel.user-v2.export');
    }
    public function download(Request $request)
    {
        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', 3600);
        $name = 'users'.date('Y-m-d-m-Y-H-i-s').'.xlsx';
//        return  $users;
//        return (new UserExport($users))->download($name);
//        return UserExport::class->collection();
//        return $request->all();
        return Excel::download(new UserExport($request->all()),$name);
    }
}
