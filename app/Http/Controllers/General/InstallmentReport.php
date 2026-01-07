<?php

namespace App\Http\Controllers\General;

use App\Http\Controllers\Controller;
use App\Models\InstallmentLog;
use Illuminate\Http\Request;

class InstallmentReport extends Controller
{
    public function index($hash)
    {
        $url  = route('installment.report',['hash' => (string) htmlspecialchars(strip_tags($hash))]);
        $path = parse_url($url)['path'] ?? abort(404);
        $installmentLog = InstallmentLog::query()->with('installment')->where('link',$path)->firstOrFail();
        $view = null;

        switch ($installmentLog->status)
        {
            case 'AskingForPayment':
                $view = $this->askingForPayment($installmentLog);
            break;

            case 'PaidAndReceipt':
                $view = $this->paidAndReceipt($installmentLog);
            break;

            case 'InvoiceAndReceipt':
                $view = $this->invoiceAndReceipt($installmentLog);
            break;

            default:
                abort(404);
            break;
        }

        return $view;
    }

    public function askingForPayment($installmentLog)
    {
        return view('InstallmentReport.askingForPayment',compact('installmentLog'));
    }

    public function paidAndReceipt($installmentLog)
    {
        return view('InstallmentReport.paidAndReceipt',compact('installmentLog'));
    }

    public function invoiceAndReceipt($installmentLog)
    {
        return view('InstallmentReport.invoiceAndReceipt',compact('installmentLog'));
    }
}
