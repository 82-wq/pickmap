<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * App\Models\EOI
 *
 * @property int $id
 * @property int $user_id
 * @property int $apply_id
 * @property int $visa_id
 * @property int $state_id
 * @property int $job_code_id
 * @property string|null $subclass
 * @property string|null $status
 * @property string|null $invitation_status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|EOI newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI query()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereEoiUpdateDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI whereUserId($value)
 * @mixin \Eloquent
 */
class EOI extends Model
{
    use HasFactory;


    protected $table = 'eoi';
    protected $guarded = [];


    public static function columns()
    {
        $columns = [
            'user_id',
            'apply_id',
            'visa_id',
            'state_id',
            'subclass',
            'job_code_id',
            'operator_id',
            'status',
            'invitation_status',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }
    protected $appends = ['show_created_at', 'show_updated_at'];

    public function getShowCreatedAtAttribute()
    {
        return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->created_at)->setTimezone('Asia/Tehran')->format('Y/m/d');
    }

    public function getShowUpdatedAtAttribute()
    {
        return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->updated_at)->setTimezone('Asia/Tehran')->format('Y/m/d');
    }

    /**
     * @return BelongsTo
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

    /**
     * @return BelongsTo
     */
    public function apply() : BelongsTo
    {
        return $this->belongsTo(Apply::class,'apply_id');
    }

    /**
     * @return BelongsTo
     */
    public function operator() : BelongsTo
    {
        return $this->belongsTo(User::class,'operator_id');
    }

    /**
     * @return BelongsTo
     */
    public function visa() : BelongsTo
    {
        return $this->belongsTo(Visa::class,'visa_id');
    }

    /**
     * @return BelongsTo
     */
    public function state() : BelongsTo
    {
        return $this->belongsTo(State::class,'state_id');
    }

    /**
     * @return BelongsTo
     */
    public function jobCode() : BelongsTo
    {
        return $this->belongsTo(JobCode::class,'job_code_id');
    }

     /**
     * @return BelongsTo
     */
    public function eoiLog() : HasMany
    {
        return $this->HasMany(EOILog::class,'eoi_id');
    }

    /**
     * @return BelongsTo
     */
    public function eoiLastLog() : HasOne
    {
        return $this->HasOne(EOILog::class,'eoi_id')->orderBy('id','DESC');
    }



    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['subclass'])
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
        if (!empty($request->type)) {
            $q->where('type', $request->type);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->apply_id)) {
            $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->operator_id)) {
            $q->where('operator_id', $request->operator_id);
        }
        if (!empty($request->state_id)) {
            $q->where('state_id', $request->state_id);
        }
        if (!empty($request->job_code_id)) {
            $q->where('job_code_id', $request->job_code_id);
        }
        if (!empty($request->subclass)) {
            $q->where('subclass', $request->subclass);
        }
        return $q;
    }
}
