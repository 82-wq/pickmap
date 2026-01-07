<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\InstallmentCash
 *
 * @property int $id
 * @property int $installment_id
 * @property int $recipient_user_id
 * @property string|null $receive_jalali_date تاریخ دریافت شمسی
 * @property string|null $receive_miladi_date تاریخ دریافت میلادی
 * @property string|null $amount_unit_receive نوع پول دریافتی
 * @property int|null $amount_dollar مبلغ دلاری دریافت شده
 * @property int|null $amount_dollar_aud مبلغ معادل دلار استرالیا
 * @property int|null $amount_rial مبلغ ریالی دریافت شده
 * @property string|null $description توضیحات
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $show_receive_miladi_date
 * @property-read \App\Models\Installment|null $installment
 * @property-read \App\Models\User|null $recipientUser
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash query()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereAmountDollar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereAmountDollarAud($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereAmountRial($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereAmountUnitReceive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereInstallmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereReceiveJalaliDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereReceiveMiladiDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereRecipientUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentCash whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class InstallmentCash extends Model
{
    protected $fillable = [
        'installment_id',
        'recipient_user_id',
        'receive_jalali_date',
        'receive_miladi_date',
        'amount_unit_receive',
        'amount_dollar',
        'amount_dollar_aud',
        'amount_rial',
        'description',
    ];
    public static function columns(array $array = [])
    {
        $columns = [
            'installment_id',
            'recipient_user_id',
            'receive_jalali_date',
            'receive_miladi_date',
            'amount_unit_receive',
            'amount_dollar',
            'amount_dollar_aud',
            'amount_rial',
            'description',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $with = ['recipientUser'];
    protected $appends = ['show_receive_miladi_date'];


    public function getShowReceiveMiladiDateAttribute()
    {
        if(!empty($this->receive_miladi_date))
            return changeDateFormat($this->receive_miladi_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function installment()
    {
        return $this->belongsTo(Installment::class,'installment_id');
    }
    /**
     * @return BelongsTo
     */
    public function recipientUser()
    {
        return $this->belongsTo(User::class,'recipient_user_id');
    }
}
