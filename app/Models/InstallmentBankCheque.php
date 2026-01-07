<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\InstallmentBankCheque
 *
 * @property int $id
 * @property int $installment_id
 * @property int $bank_account_id
 * @property int|null $issued_user_id صادره در وجه
 * @property string|null $cheque_number
 * @property string|null $due_date تاریخ سررسید چک
 * @property string|null $receive_date تاریخ دریافت چک
 * @property string|null $receipt_date تاریخ وصول چک
 * @property int|null $amount مبلغ چک
 * @property string|null $description توضیحات
 * @property string|null $status check_passed: وصول شد ,
 * check_received: دریافت شد ,
 * check_returned: عودت داده شد ,
 * check_bounced: برگشت خورد ,
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BankAccount|null $bankAccount
 * @property-read string|null $show_created_at
 * @property-read string|null $show_created_at_jalali
 * @property-read string|null $show_updated_at
 * @property-read \App\Models\Installment|null $installment
 * @property-read \App\Models\User|null $issuedUser
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque query()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereBankAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereChequeNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereInstallmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereIssuedUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereReceiptDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereReceiveDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentBankCheque whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class InstallmentBankCheque extends Model
{
    protected $fillable = [
        'installment_id',
        'bank_account_id',
        'cheque_number',
        'due_date',
        'receive_date',
        'status_date',
        'amount',
        'description',
        'status',
    ];
    public static function columns(array $array = [])
    {
        $columns = [
            'installment_id',
            'bank_account_id',
            'cheque_number',
            'due_date',
            'receive_date',
            'status_date',
            'amount',
            'description',
            'status',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $with = ['bankAccount'];

    protected $appends = ['show_created_at','show_created_at_jalali','show_updated_at'];

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }


    /**
     * @return string|null
     */
    public function getShowCreatedAtJalaliAttribute()
    {
        if(!empty($this->created_at)){
            $created_at = Carbon::parse($this->created_at)->timezone('Asia/Tehran')->format('Y/m/d');
            return date_to_jdate($created_at,true,'Y/m/d');
        }
        return null;
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    public function installment()
    {
        return $this->belongsTo(Installment::class,'installment_id');
    }
    /**
     * @return BelongsTo
     * نام بانک دریافت کننده/ذینفع
     */
    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class,'bank_account_id');
    }
//    /**
//     * @return BelongsTo
//     * صادره در وجه
//     */
//    public function issuedUser()
//    {
//        return $this->belongsTo(User::class,'issued_user_id');
//    }
}
