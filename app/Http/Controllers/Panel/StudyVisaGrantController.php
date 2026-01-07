<?php

namespace App\Http\Controllers\Panel;

use App\Exports\ApplyAssessmentExport;
use App\Exports\StudyVisaGrantExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\AddressRequest;
use App\Models\Address;
use App\Models\DiscountCode;
use App\Models\JobCode;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;


class StudyVisaGrantController extends Controller
{
    protected $feature = 'study-visa-grant';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function index(Request $request)
    {
        if($request->has('export') && $request->get('export') == 'excel'){
            $time = Carbon::now()->setTimezone("Asia/Tehran")->format('Y-m-d-H-i-s');
            $name = 'student_visa_grant_report__'.$time.'.xlsx';
            return Excel::download(new StudyVisaGrantExport($request), $name);
        }
        return view('panel.studyVisaGrant.index');
    }


}
