<?php

namespace App\Models;

use Eloquent;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;


/**
 * App\Models\EvaluatorFee
 *
 * @property int                           $id
 * @property int                           $apply_id
 * @property int                           $user_id
 * @property int                           $visa_id
 * @property string                        $payment_type
 * @property string                        $payer_type
 * @property string                        $unit
 * @property int                           $price
 * @property string                        $description
 * @property string                        $payment_step
 * @property string                        $status
 * @property mixed|null                    $paid_and_receipt_date
 * @property string|null                   $paid_and_receipt_path
 * @property mixed|null                    $invoice_and_receipt_date
 * @property string|null                   $invoice_and_receipt_path
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property-read Collection|Activity[]    $activities
 * @property-read int|null                 $activities_count
 * @property-read Apply                    $apply
 * @property-read UrlGenerator|string|null $invoice_and_receipt_url
 * @property-read UrlGenerator|string|null $paid_and_receipt_url
 * @property-read string|null              $show_created_at
 * @property-read string|null              $show_invoice_and_receipt_date
 * @property-read string|null              $show_paid_and_receipt_date
 * @property-read string                   $show_price
 * @property-read array|string|null        $show_unit
 * @property-read string|null              $show_updated_at
 * @property-read array|string|null        $status_fa
 * @property-read User                     $user
 * @property-read Visa                     $visa
 * @method static Builder|EvaluatorFee newModelQuery()
 * @method static Builder|EvaluatorFee newQuery()
 * @method static Builder|EvaluatorFee query()
 * @method static Builder|EvaluatorFee whereApplyId($value)
 * @method static Builder|EvaluatorFee whereCreatedAt($value)
 * @method static Builder|EvaluatorFee whereDescription($value)
 * @method static Builder|EvaluatorFee whereId($value)
 * @method static Builder|EvaluatorFee whereInvoiceAndReceiptDate($value)
 * @method static Builder|EvaluatorFee whereInvoiceAndReceiptPath($value)
 * @method static Builder|EvaluatorFee wherePaidAndReceiptDate($value)
 * @method static Builder|EvaluatorFee wherePaidAndReceiptPath($value)
 * @method static Builder|EvaluatorFee wherePayerType($value)
 * @method static Builder|EvaluatorFee wherePaymentStep($value)
 * @method static Builder|EvaluatorFee wherePaymentType($value)
 * @method static Builder|EvaluatorFee wherePrice($value)
 * @method static Builder|EvaluatorFee whereStatus($value)
 * @method static Builder|EvaluatorFee whereUnit($value)
 * @method static Builder|EvaluatorFee whereUpdatedAt($value)
 * @method static Builder|EvaluatorFee whereUserId($value)
 * @method static Builder|EvaluatorFee whereVisaId($value)
 * @property int $audit_agent_id
 * @property int $hourly_price
 * @property int|null $work_time_minutes
 * @property-read \App\Models\User|null $auditAgent
 * @property-read array|string|null $status_list
 * @method static Builder|EvaluatorFee whereAuditAgentId($value)
 * @method static Builder|EvaluatorFee whereHourlyPrice($value)
 * @method static Builder|EvaluatorFee whereWorkTimeMinutes($value)
 * @mixin Eloquent
 */
class EvaluatorFee extends Model
{

    protected $table = 'evaluator_fee';

    protected $guarded = [];


    public static function columns(array $array = [])
    {
        $columns = [
            'audit_agent_id',
            'apply_id',
            'user_id',
            'visa_id',
            'payment_type',
            'payer_type',
            //'unit',
            //'price',
            //'hourly_price',
            'description',
            'payment_step',
            'work_time_minutes',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'paid_and_receipt_date'    => 'date:Y-m-d',
        'invoice_and_receipt_date' => 'date:Y-m-d',
    ];

    public $appends = [
        'paid_and_receipt_url',
        'invoice_and_receipt_url',
        'status_list',
        'status_fa',
        'show_paid_and_receipt_date',
        'show_invoice_and_receipt_date',
        'show_created_at',
        'show_updated_at'
    ];

    /**
     * @return string|null
     */
    public function getShowInvoiceAndReceiptDateAttribute()
    {
        return changeDateFormat($this->invoice_and_receipt_date, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowPaidAndReceiptDateAttribute()
    {
        return changeDateFormat($this->paid_and_receipt_date, UserCustomFormat());
    }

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
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
    }

    /**
     * @return string
     */
    public function getShowPriceAttribute()
    {
        return ($this->price . ' ' . __($this->show_unit));
    }

    /**
     * @return array|string|null
     */
    public function getShowUnitAttribute()
    {
        return $this->unit == 'Dollar' ? ' AUD' : ' IRR';
    }

    /**
     * @return array|string|null
     */
    public function getStatusFaAttribute()
    {
        return __($this->status);
    }

    /**
     * @return array|string|null
     */
    public function getStatusListAttribute()
    {
        $status = $this->status;
        $roles = Auth::User()->getRoleNames()->toArray();
        $allStatus = [
            [
                'status'         => "Unpaid",
                'text'           => __("Unpaid"),
                'message'        => '',
                'image'          => asset("/assets/images/4882073.png"),
                'is_completed'   => in_array($status, [
                    'Unpaid',
                    'DepositRequest',
                    'DifficultyPaying',
                    'PaidAndReceipt',
                    'InvoiceAndReceipt'
                ]),
                'auth_is_change' => in_array('auditAgent', $roles) ? true : false
            ],
        ];


        if ($status == 'DifficultyPaying') {
            $allStatus[] = [
                'status'         => "DifficultyPaying",
                'text'           => __("DifficultyPaying"),
                'message'        => '',
                'image'          => asset("/assets/images/4221617.png"),
                'is_completed'   => in_array($status, ['DifficultyPaying']),
                'auth_is_change' => in_array('auditAgent', $roles) ? true : false
            ];
        }


        $allStatus[] = [
            'status'         => "DepositRequest",
            'text'           => __("DepositRequest"),
            'message'        => '',
            'image'          => asset("/assets/images/1980658.png"),
            'is_completed'   => in_array($status, ['DepositRequest', 'PaidAndReceipt', 'InvoiceAndReceipt']),
            'auth_is_change' => !in_array('auditAgent', $roles) ? true : false
        ];

        $allStatus[] = [
            'status'         => "PaidAndReceipt",
            'text'           => __("PaidAndReceipt"),
            'message'        => '',
            'image'          => asset("/assets/images/4221617.png"),
            'is_completed'   => in_array($status, ['PaidAndReceipt', 'InvoiceAndReceipt']),
            'auth_is_change' => in_array('auditAgent', $roles) ? true : false
        ];

        return $allStatus;
    }

    /**
     * @return UrlGenerator|string|null
     */
    public function getPaidAndReceiptUrlAttribute()
    {
        return !empty($this->paid_and_receipt_path) ? url($this->paid_and_receipt_path) : null;
    }

    /**
     * @return UrlGenerator|string|null
     */
    public function getInvoiceAndReceiptUrlAttribute()
    {
        return !empty($this->invoice_and_receipt_path) ? url($this->invoice_and_receipt_path) : null;
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function auditAgent()
    {
        return $this->belongsTo(User::class, 'audit_agent_id');
    }

    /**
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['payment_type', 'description'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }

    /**
     * Scope a query to only include popular users.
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
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->payment_type)) {
            $q->where('payment_type', $request->payment_type);
        }
        if (!empty($request->payer_type)) {
            $q->where('payer_type', $request->payer_type);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        return $q;
    }
}
