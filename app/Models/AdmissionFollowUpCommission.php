<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\AdmissionFollowUpCommission
 *
 * @property int $id
 * @property int $admission_id
 * @property string|null $commission_number شماره کمیسیون
 * @property string|null $send_receipt_by ارسال رسید توسط
 * @property int|null $price مبلغ
 * @property string|null $date تاریخ
 * @property string|null $transaction_number شماره تراکنش
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission query()
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereAdmissionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereCommissionNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereSendReceiptBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereTransactionNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdmissionFollowUpCommission whereUpdatedAt($value)
 * @property-read \App\Models\Admission|null $admission
 * @property-read mixed $show_date
 * @mixin \Eloquent
 */
class AdmissionFollowUpCommission extends Model
{
    //has test
    use HasFactory;

    //Connect to table
    protected $table = 'admission_follow_up_commission';

    //guarded list
    public $guarded = [];

    /**
     * fillable columns
     * @var string[]
     */
    protected $fillable = ['admission_id', 'commission_number', 'send_receipt_by', 'price', 'date','transaction_number'];
    /**
     * list of columns in table
     */
    public static function columns() : array
    {
        $columns = [
            'admission_id',
            'commission_number',
            'send_receipt_by',
            'price',
            'date',
            'transaction_number',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $appends = ['show_date'];

    public function getShowDateAttribute()
    {
        if(!empty($this->date))
            return Carbon::parse($this->date)->format('Y/m/d');
        return null;
    }


    /**
     * relation to admission table by admission_id
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admission()
    {
        return $this->belongsTo(Admission::class,'admission_id');
    }


    /**
     * Scope a query to only include popular users.
     * search by orWhere in column of table
     * you can change array to add more columns in search query
     *
     * @param string $keyword
     * @param array $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['commission_number', 'transaction_number','send_receipt_by','price'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }

    /**
     * Scope a query to only include popular users.
     * Filter Query by parameters in Request => $request
     *
     * @param       $request
     * @param array $columns
     *
     * @return Builder
     */
    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if (!empty($request->admission_id)) {
            $q->where('admission_id', $request->admission_id);
        }
        if (!empty($request->commission_number)) {
            $q->where('commission_number', $request->commission_number);
        }
        if (!empty($request->transaction_number)) {
            $q->where('transaction_number', $request->transaction_number);
        }
        if (!empty($request->date)) {
            $q->where('date', $request->date);
        }
        return $q;
    }
}
