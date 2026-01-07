<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\InstallmentDepositToBank
 *
 * @property int $id
 * @property int $installment_id
 * @property int $bank_account_id
 * @property string|null $date_of_deposit_jalali تاریخ واریز شمسی
 * @property string|null $date_of_deposit تاریخ واریز میلادی
 * @property int|null $amount مبلغ واریز شده
 * @property int|null $amount_dollar مبلغ واریز شده (دلاری)
 * @property string|null $unit
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BankAccount|null $bankAccount
 * @property-read mixed $date_of_deposit_jalali_numeric
 * @property-read mixed $show_date_of_deposit
 * @property-read \App\Models\Installment|null $installment
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank query()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereAmountDollar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereBankAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereDateOfDeposit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereDateOfDepositJalali($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereInstallmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentDepositToBank whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class InstallmentDepositToBank extends Model
{
    protected $fillable = [
        'installment_id',
        'bank_account_id',
        'date_of_deposit_jalali',
        'date_of_deposit',
        'amount',
        'amount_dollar',
        'unit',
        'description',
        'is_pose',
    ];
    public static function columns(array $array = [])
    {
        $columns = [
            'installment_id',
            'bank_account_id',
            'date_of_deposit_jalali',
            'date_of_deposit',
            'amount',
            'amount_dollar',
            'unit',
            'description',
            'is_pose',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $with = ['bankAccount'];
    protected $appends = ['show_date_of_deposit','date_of_deposit_jalali_numeric'];

    public function getShowDateOfDepositAttribute()
    {
        if(!empty($this->date_of_deposit))
            return changeDateFormat($this->date_of_deposit, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getDateOfDepositJalaliNumericAttribute()
    {
        if(!empty($this->date_of_deposit_jalali))
            return (int) str_replace('/','',$this->date_of_deposit_jalali);
        return null;
    }
    /**
     * @return BelongsTo
     */
    public function installment()
    {
        return $this->belongsTo(Installment::class,'installment_id');
    }
    /**
     * @return BelongsTo
     */
    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class,'bank_account_id');
    }
}
