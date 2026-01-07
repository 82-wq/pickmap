<?php

namespace App\Models;
use App\Models\Model;
use App\Models\User;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class OldActionStudentVisa extends Model
{
    protected $table = 'old_action_student_visa';

    public $timestamps = TRUE;

    public $guarded = [];

    public static function columns()
    {
        $columns = ['apply_id','user_id','visa_id', 'country_id', 'institute', 'course', 'description', 'application_registration_date','date_of_receiving_the_result','offer_status'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    public $appends = [
        'show_application_registration_date',
        'show_date_of_receiving_the_result',
        'show_created_at',
        'show_updated_at'
    ];

    protected $casts = [
        'application_registration_date'       => 'date:Y-m-d',
        'date_of_receiving_the_result'       => 'date:Y-m-d',
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];


    /**
     * @return string|null
     */
    public function getShowApplicationRegistrationDateAttribute()
    {
        return changeDateFormat($this->application_registration_date, UserCustomFormat());
    }
    /**
     * @return string|null
     */
    public function getShowDateOfReceivingTheResultAttribute()
    {
        return changeDateFormat($this->date_of_receiving_the_result, UserCustomFormat());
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
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
    }

    /**
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id');
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo
     */
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }


    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['course', 'description'])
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
//        if ($request->is_chunk_apply) {
//            $q->whereIn('user_id', $request->chunk_list_user_ids);
//        }
        if (!empty($request->user_id)) {
            $q->where(['user_id' => $request->user_id]);
        }
        if (!empty($request->visa_id)) {
            $q->where(['visa_id' => $request->visa_id]);
        }
        if (!empty($request->apply_id)) {
            $q->where(['apply_id' => $request->apply_id]);
        }
        if (!empty($request->country_id)) {
            $q->where(['country_id' => $request->country_id]);
        }
        return $q;
    }
}
