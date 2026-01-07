<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InstallmentLogRequest;
use App\Models\Apply;
use App\Models\Category;
use App\Models\EvaluatorFee;
use App\Models\Installment;
use App\Models\InstallmentLog;
use App\Models\User;
use App\Notifications\FirebaseNotification;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use TCPDF;
use Notification;

class InstallmentLogController extends Controller
{

    protected $feature = 'installmentlogs';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return $this->dataTable($request);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param InstallmentLogRequest $request
     *
     * @return int
     */
    public function store(InstallmentLogRequest $request)
    {
//        return $request->all();
        //        return success_false($request->all(),'dfds');
        $installment = Installment::query()->where('id', $request->installment_id)->with(['user', 'visa'])->first();
        $apply = Apply::query()->where([
            'user_id' => $installment->user_id,
            'visa_id' => $installment->visa_id
        ])->first();
        $installment->update(['status' => $request->status]);
        $InstallmentLog = InstallmentLog::query()->create(MagicQuery(InstallmentLog::columns(), $request, collect(null)));

        //generate deposit id
        if($request->get('status') == 'AskingForPayment'){
            if(in_array($installment->category_id,[5,6,7,8,9,148,149,150,151,152,153,154,155,156])){
                $category = Category::query()->where(['id' => $installment->category_id])->first();
                $user = User::query()->where(['id' => $installment->user_id])->first();
                $visa_id = $installment->visa_id;
                $deposit_id = '1'.($visa_id < 10 ? '0'.$visa_id : $visa_id) . ($category ? $category->symbol : '') . ($user ? $user->national_code : '');
                $installment->update(['deposit_id' => $deposit_id]);
            }
        }

        //for stopped by finance in apply table
        $array_staus_with_file = ['AskingForPayment','BorrowAndReceipt'];
        if (in_array($request->get('status'),$array_staus_with_file) && !$request->hasFile('payment_receipt')) {
            if ($request->has('received_on_whatsapp') && $request->get('received_on_whatsapp') == 1) {
                $installment->update(
                    [
                        'stopped_by_finance' => NULL,
                        'received_on_whatsapp' => $request->received_on_whatsapp
                    ]
                );
            } else {
                $installment->update(
                    [
                        'stopped_by_finance' => Carbon::now()->addDays(7),
                        'received_on_whatsapp' => 0
                    ]
                );
            }
        } else {
            $installment->update(['stopped_by_finance' => NULL, 'received_on_whatsapp' => 0]);
        }

        //اگر ادمین از داخل پنل فاکترورو آپلودو کرد وضعیت تغییر کند به pending
        if ($request->get('status') == "AskingForPayment"
            && $request->get('admin_type') == "change_status"
            && $request->hasFile('payment_receipt')) {
            Installment::where(['id' => $request->installment_id])->update(['status' => 'Pending']);
        }


        if (in_array($request->status, ['AskingForPayment', 'InvoiceAndReceipt'])) {
            // create a random hash for showing installment report
            $uniqeHash = hash('crc32', time() . random_int(0, 999));
            if ($request->hasFile('payment_receipt')) {
                $url = $request->file('payment_receipt')->store('uploads/'.date('Ym'), ['disk' => 'uploads']);
            } else {
                $url = '/installment/' . $uniqeHash . '/report';
            }
            $InstallmentLog->link = $url;
        }
        if (in_array($request->status, ['PaidAndReceipt'])) {
            $url = NULL;
            if ($request->hasFile('payment_receipt')) {
                $url = $request->file('payment_receipt')->store('uploads/'.date('Ym'), ['disk' => 'uploads']);
            }
            $InstallmentLog->link = $url;
        }
        if (in_array($request->status, ['BorrowAndReceipt', 'PaidThirdParty'])) {
            $url = NULL;
            if ($request->hasFile('payment_receipt')) {
                $url = $request->file('payment_receipt')->store('uploads/'.date('Ym'), ['disk' => 'uploads']);
            }
            $InstallmentLog->link = $url;
        }
        $InstallmentLog->save();


        //send notif
        if ($request->get('status') == "AskingForPayment" && !$request->hasFile('payment_receipt')) {
            $UserTokens = DB::table('personal_access_tokens')
                ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $installment->user_id])
                ->whereNotNull('notification_token')
                ->pluck('notification_token')
                ->toArray();
            if (!empty($UserTokens)) {
                Notification::sendNow(null, new FirebaseNotification($UserTokens, 'پرداخت قسط', 'زمان پرداخت قسط شما فرا رسیده است. لطفا وارد گزینه امور مالی در پیک‌مپ شوید و فیش واریزی خود را آپلود نمایید.'));
            }
        }
        return checkBack("store");
    }

    // updated by installment-log-card
    public function update($id)
    {
        $installmentLog = InstallmentLog::findOrFail($id);
        $installmentLog->update(['done_date' => Carbon::now()]);
        return checkBack("update");
    }

    /**
     * ! depricate: this method not used anymore
     * @param $html
     *
     * @return string
     */
    public function savePDF($html)
    {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        //		$fontname = TCPDF_FONTS::addTTFfont('https://visapickmap.com/assets/fonts/IRANSans.ttf', 'TrueTypeUnicode', '', 96);
        //		$pdf->SetFont($fontname, '', 14, '', false);
        // add a page
        $pdf->AddPage();

        // get the current page break margin
        $bMargin = $pdf->getBreakMargin();
        // get current auto-page-break mode
        $auto_page_break = $pdf->getAutoPageBreak();
        // disable auto-page-break
        $pdf->SetAutoPageBreak(false, 0);
        // set bacground image
        $img_file = 'https://visapickmap.com/assets/site/Sarbarg.jpg?time=' . time();
        $pdf->Image($img_file, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
        // restore auto-page-break status
        $pdf->SetAutoPageBreak($auto_page_break, $bMargin);
        // set the starting point for the page content
        $pdf->setPageMark();
        $lg = array();
        $lg['a_meta_charset'] = 'UTF-8';
        //		$lg['a_meta_dir'] = 'rtl';
        //		$lg['a_meta_language'] = 'fa';
        $pdf->setLanguageArray($lg);

        $pdf->WriteHTML($html, true, 0, true, 0);
        $name = Str::random(64) . '.pdf';
        $url = '/uploads/installment/' . $name;
        $path = public_path('/uploads/installment') . '/' . $name;
        $pdf->Output($path, 'F');
        return $url;
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param InstallmentLog $installmentLog
     *
     * @return Application|JsonResponse|RedirectResponse|Redirector|int
     */
    public function destroy($id)
    {
        $role = auth()->user()->roles->pluck('name')->toArray();
        $permissions = auth()->user()->permissions->pluck('name')->toArray();

        if(in_array('superAdmin',$role) || in_array('installmentlogs.destroy',$permissions)){
            $delete = InstallmentLog::where(['id'=>$id])->first()->delete();
            return checkBack("destroy");
        }else{
            return checkBack("customMessage",'','Access denied!');
        }

    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        if ($request->get('installment_id') == 0){
            return [];
        }
        $q = InstallmentLog::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = InstallmentLog::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with('creator')->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'installmentLogId' => $value->id,
                    'status' => $this->makeSpan($value->status),
                    'date' => $value->show_date,
                    'date_jalali' => $value->date_jalali ? $value->date_jalali : '',
                    'description' => $value->description,
                    'link' => !empty($value->url) ? $this->linkButton($value->url) : '-----',
                    'creator_id' => $value->creator->full_name,
                    'created_at' => $value->show_created_at,
                    'action' => $this->makeButton($value->id, 'installmentlogs', ['destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
