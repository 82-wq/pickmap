<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Certificate
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $visa_id
 * @property int|null $apply_id
 * @property string|null $title
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string|null $company_name
 * @property string|null $link
 * @property string|null $description
 * @property string|null $communication
 * @property string|null $status
 * @property string|null $reject_note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $show_end_date
 * @property-read mixed $show_start_date
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \App\Models\Visa|null $visa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CertificateVisa> $visas
 * @property-read int|null $visas_count
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate query()
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereCommunication($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certificate whereVisaId($value)
 * @mixin \Eloquent
 */
class Certificate extends Model
{
    protected $table = 'certificates';

    protected $fillable = [
        'user_id',
//        'visa_id',
//        'apply_id',
        'title',
        'start_date',
        'end_date',
        'company_name',
        'link',
        'description',
        'communication',
        'status',
        'reject_note',
    ];

    public static function columns($array = [])
    {
        $columns = [
            'user_id',
//            'visa_id',
//            'apply_id',
            'title',
            'start_date',
            'end_date',
            'company_name',
            'link',
            'description',
            'communication',
            'status',
            'reject_note',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }


    protected $casts = [];


    public $appends = [
        'show_end_date',
        'show_start_date',
    ];

    public function getShowEndDateAttribute()
    {
        return $this->end_date ? changeDateFormat(Carbon::parse($this->end_date), UserCustomFormat()) : null;
    }
    public function getShowStartDateAttribute()
    {
        return $this->start_date ? changeDateFormat(Carbon::parse($this->start_date), UserCustomFormat()) : null;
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
    public function visas()
    {
        return $this->hasMany(CertificateVisa::class,'certificate_id','id');
    }

    public function visa()
    {
        return $this->belongsTo(Visa::class,'visa_id');
    }
    public function apply()
    {
        return $this->belongsTo(Apply::class,'apply_id');
    }

//    public function certificateMedias()
//    {
//        return $this->hasMany(CertificateMedia::class,'certificate_id');
//    }

    public function userMedias()
    {
        return $this->morphMany(UserMedia::class,'mediaable');
    }

}
