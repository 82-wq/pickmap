<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\DependentCitizenship
 *
 * @property int $id
 * @property int $dependent_id
 * @property int|null $country_id
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $user_id
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Country|null $country
 * @property-read \App\Models\Dependent|null $dependent
 * @property-read string|null $show_end_date
 * @property-read string|null $show_start_date
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\DependentCitizenshipFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship query()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereDependentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCitizenship whereUserId($value)
 * @mixin \Eloquent
 */
class DependentCitizenship extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $with = ['country'];
    protected $fillable = ['id','dependent_id','user_id','country_id','start_date','end_date','status'];

    public $appends = [
        'show_start_date',
        'show_end_date',
    ];


    /**
     * @return string|null
     */
    public function getShowStartDateAttribute()
    {
        return !empty($this->start_date) ? $this->start_date : null;
    }

    /**
     * @return string|null
     */
    public function getShowEndDateAttribute()
    {
        return !empty($this->end_date) ? $this->end_date : null;
    }


    public function country()
    {
        return $this->belongsTo(Country::class,'country_id');
    }

    public function dependent()
    {
        return $this->belongsTo(Dependent::class,'dependent_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
