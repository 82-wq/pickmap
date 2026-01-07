<?php

namespace App\Models;

use App\Http\Resources\Panel\V3\InstallmentCashResource;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Installment
 * This is the model class for table "installments"
 *
 * @property int $id
 * @property int|null $apply_id
 * @property int $user_id
 * @property int|null $visa_id
 * @property string|null $title
 * @property string $unit
 * @property int $price
 * @property string|null $description
 * @property int $gst_percentage
 * @property string|null $payment_step
 * @property string|null $invoice_step
 * @property string $status
 * @property string|null $reminder_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null $activities_count
 * @property-read string|null $reminder_date_show
 * @property-read string|null $show_created_at
 * @property-read string $show_price
 * @property-read string|null $show_updated_at
 * @property-read array|string|null $status_fa
 * @property-read array|string|null $unit_fa
 * @property-read Collection|InstallmentLog[] $installmentLogs
 * @property-read int|null $installment_logs_count
 * @property-read User $user
 * @property-read Visa|null $visa
 * @method static Builder|Installment newModelQuery()
 * @method static Builder|Installment newQuery()
 * @method static Builder|Installment query()
 * @method static Builder|Installment whereApplyId($value)
 * @method static Builder|Installment whereCreatedAt($value)
 * @method static Builder|Installment whereDescription($value)
 * @method static Builder|Installment whereGstPercentage($value)
 * @method static Builder|Installment whereId($value)
 * @method static Builder|Installment whereInvoiceStep($value)
 * @method static Builder|Installment wherePaymentStep($value)
 * @method static Builder|Installment wherePrice($value)
 * @method static Builder|Installment whereReminderDate($value)
 * @method static Builder|Installment whereStatus($value)
 * @method static Builder|Installment whereTitle($value)
 * @method static Builder|Installment whereUnit($value)
 * @method static Builder|Installment whereUpdatedAt($value)
 * @method static Builder|Installment whereUserId($value)
 * @method static Builder|Installment whereVisaId($value)
 * @property int|null $category_id
 * @property string|null $label
 * @property int|null $sort
 * @property string|null $stopped_by_finance
 * @property int|null $received_on_whatsapp
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\Category|null $category
 * @property-read string|null $category_type
 * @property-read string|null $full_name
 * @property-read string|null $show_price_with_percent
 * @property-read array|string|null $show_status
 * @property-read array|string|null $show_unit
 * @property-read array|string|null $status_list
 * @property-read Collection<int, \App\Models\InstallmentBankCheque> $installmentBankCheque
 * @property-read int|null $installment_bank_cheque_count
 * @property-read Collection<int, \App\Models\InstallmentCash> $installmentCash
 * @property-read int|null $installment_cash_count
 * @property-read Collection<int, \App\Models\InstallmentDepositToBank> $installmentDepositToBank
 * @property-read int|null $installment_deposit_to_bank_count
 * @method static Builder|Installment whereCategoryId($value)
 * @method static Builder|Installment whereLabel($value)
 * @method static Builder|Installment whereReceivedOnWhatsapp($value)
 * @method static Builder|Installment whereSort($value)
 * @method static Builder|Installment whereStoppedByFinance($value)
 * @mixin Eloquent
 */
class Installment extends Model
{

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'apply_id',
            'user_id',
            'visa_id',
            'category_id',
            'price',
            'unit',
            'gst_percentage',
            'sure_charge',
            'payment_step',
            'invoice_step',
            'reminder_date',
            'description',
            'label',
            'sort',
            'deposit_id',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $with = ['visa'];

    protected $casts = [
        'pay_date' => 'date:Y-m-d',
        'invoice_date' => 'date:Y-m-d',
        'reject_date' => 'date:Y-m-d'
    ];

    public $appends = [
        'title',
        'unit_fa',
        'show_unit',
        'status_fa',
        'show_status',
        'status_list',
        'show_price',
        'show_price_with_gst_percent',
        'show_full_price',
        'reminder_date_show',
        'show_created_at',
        'show_updated_at',
        'full_name',
        'category_type',
    ];

    /**
     * @return string|null
     */
    public function getShowFullPriceAttribute()
    {
        $price = $this->price + ($this->price * $this->gst_percentage / 100);
        $sureCharge = !empty($this->sure_charge) ? floatval($this->sure_charge) : 0;
        if($sureCharge > 0){
            $price = $price + ($price * ($sureCharge / 100));
        }

        return !empty($price) ? round(floatval($price),2) : '';
    }

    public function getShowPriceWithGstPercentAttribute()
    {
        $price = $this->price + ($this->price * $this->gst_percentage / 100);
        return $price ? $price : '';
    }

    /**
     * @return string|null
     */
    public function getShowPriceWithPercentAttribute()
    {
        $price = $this->price + ($this->price * $this->gst_percentage / 100);
        return $price ? $price : '';
    }

    /**
     * @return string|null
     */
    public function getTitleAttribute()
    {
        return !empty($this->category) ? $this->category->en_name : '';
    }

    /**
     * @return string|null
     */
    public function getCategoryTypeAttribute()
    {
        return !empty($this->category) ? $this->category->other['type'] : '';
    }

    /**
     * @return string|null
     */
    public function getFullNameAttribute()
    {
        return !empty($this->category) ? $this->category->full_name : '';
    }

    /**
     * @return string|null
     */
    public function getReminderDateShowAttribute()
    {
        return changeDateFormat($this->reminder_date, UserCustomFormat());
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
        return (number_format($this->price) . ' ' . __($this->unit));
    }

    /**
     * @return array|string|null
     */
    public function getUnitFaAttribute()
    {
        return __($this->unit);
    }

    /**
     * @return array|string|null
     */
    public function getShowUnitAttribute()
    {
        return $this->unit == 'Dollar' ? ' AUD' : ' IIR';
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
    public function getShowStatusAttribute()
    {
        return __($this->status);
    }

    /**
     * @return array|string|null
     */
    public function getStatusListAttribute()
    {
        $status = $this->status;
        $allStatus = [
            [
                'status' => "Unpaid",
                'text' => __("Unpaid"),
                'message' => '',
                'image' => asset("/assets/images/4882073.png"),
                'is_completed' => in_array($status, ['Unpaid', 'AskingForPayment', 'Pending', 'DifficultyPaying', 'PaidAndReceipt', 'InvoiceAndReceipt', "BorrowAndReceipt", "PaidThirdParty"])
            ],
            [
                'status' => $status == 'DifficultyPaying' ? "DifficultyPaying" : "AskingForPayment",
                'text' => $status == 'DifficultyPaying' ? __("DifficultyPaying") : __("AskingForPayment"),
                'message' => $status == 'DifficultyPaying' ? __("Waiting to resend the file") : '',
                'image' => asset("/assets/images/3224992.png"),
                'is_completed' => in_array($status, ['AskingForPayment', 'Pending', 'DifficultyPaying', 'PaidAndReceipt', 'InvoiceAndReceipt', "BorrowAndReceipt", "PaidThirdParty"])
            ],
            [
                'status' => "Pending",
                'text' => __("Pending"),
                'message' => '',
                'image' => asset("/assets/images/1980658.png"),
                'is_completed' => in_array($status, ['Pending', 'PaidAndReceipt', 'InvoiceAndReceipt', "BorrowAndReceipt", "PaidThirdParty"])
            ],
            [
                'status' => "PaidAndReceipt",
                'text' => __("PaidAndReceipt"),
                'message' => '',
                'image' => asset("/assets/images/4221617.png"),
                'is_completed' => in_array($status, ['PaidAndReceipt', 'InvoiceAndReceipt', "BorrowAndReceipt", "PaidThirdParty"])
            ],
        ];

        if ($this->category_type == 'borrow') {
            $allStatus[] = [
                'status' => "BorrowAndReceipt",
                'text' => __("BorrowAndReceipt"),
                'message' => '',
                'image' => asset("/assets/images/4388460.png"),
                'is_completed' => in_array($status, ['BorrowAndReceipt'])
            ];
        } elseif ($this->category_type == 'installment') {
            $allStatus[] = [
                'status' => "InvoiceAndReceipt",
                'text' => __("InvoiceAndReceipt"),
                'message' => '',
                'image' => asset("/assets/images/4388460.png"),
                'is_completed' => in_array($status, ['InvoiceAndReceipt'])
            ];
        } elseif ($this->category_type == 'thirdparty') {
            $allStatus[] = [
                'status' => "PaidThirdParty",
                'text' => __("PayToThirdParty"),
                'message' => '',
                'image' => asset("/assets/images/4388460.png"),
                'is_completed' => in_array($status, ['PaidThirdParty'])
            ];
        }
        return $allStatus;
    }

    /**
     * @return BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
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
     * @return HasMany
     */
    public function installmentLogs()
    {
        return $this->hasMany(InstallmentLog::class)->orderBy('id', 'desc');
    }

    /**
     * @return HasMany
     */
    public function installmentDepositToBank()
    {
        return $this->hasMany(InstallmentDepositToBank::class, 'installment_id')->orderBy('id', 'ASC');
    }

    /**
     * @return HasMany
     */
    public function installmentBankCheque()
    {
        return $this->hasMany(InstallmentBankCheque::class, 'installment_id')->orderBy('id', 'ASC');
    }

    /**
     * @return HasMany
     */
    public function installmentCash()
    {
        return $this->hasMany(InstallmentCash::class, 'installment_id')->orderBy('id', 'ASC');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = [
        'title',
        'price',
        'unit',
        'gst_percentage',
        'payment_step',
        'invoice_step'
    ])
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
        if ($request->is_chunk_apply) {
            $q->whereIn('user_id', $request->chunk_list_user_ids);
        }
        if (!empty($request->user_id)) {
            $q = $q->where('user_id', $request->user_id);
        }
        if (!empty($request->visa_id)) {
            $q = $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->apply_id)) {
            $q = $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->title)) {
            $q = $q->where('title', $request->title);
        }
        if (!empty($request->status)) {
            $q = $q->where('status', $request->status);
        }
        if (!empty($request->unit)) {
            $q = $q->where('unit', $request->unit);
        }
        if (!empty($request->category_id)) {
            $q = $q->where('category_id', $request->category_id);
        }
        if (!empty($request->has_gst_percentage) && $request->has_gst_percentage == 1) {
            $q = $q->where('gst_percentage', '>', 0);
        }
        if (!empty($request->start_date_at) && !empty($request->end_date_at)) {
            $from = Carbon::parse($request->start_date_at);
            $to = Carbon::parse($request->end_date_at);
            $q = $q->whereBetween('updated_at', [$from, $to]);
        }
        if (!empty($request->installment_type) && $request->installment_type == 'borrow') {
            //اداره مهاجرت
            $q = $q->whereIn('category_id', [12, 13, 14, 15, 16, 17, 18]);
        }
        if (!empty($request->installment_type) && $request->installment_type == 'Visapick') {
            //ویزاپیک
            $q = $q->whereIn('category_id', [5, 6, 7, 8, 9, 19, 52]);
        }
        if (!empty($request->installment_type) && $request->installment_type == 'ThirdParty') {
            //شخص سوم
            $q = $q->whereIn('category_id', [10, 11]);
        }
        if (!empty($request->installment_type) && $request->installment_type == 'assessment') {
            //سازمان ارزیاب
            $q = $q->whereIn('category_id', [110, 111, 112, 113, 114, 115, 116, 117]);
        }

        return $q;
    }

}
