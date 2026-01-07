<?php

namespace App\Models;

use App\Constants\CitizenshipConstant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\CitizenshipOrPr
 *
 * @property int $id
 * @property int|null $country_id
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $user_id
 * @property string|null $type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Country|null $country
 * @property-read mixed $show_created_at
 * @property-read mixed $show_end_date
 * @property-read mixed $show_start_date
 * @property-read mixed $show_updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr query()
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CitizenshipOrPr whereUserId($value)
 * @mixin \Eloquent
 */
class CitizenshipOrPr extends Model
{
    use HasFactory;
    protected $table = 'citizenship_or_pr';
    public $appends = ['show_created_at', 'show_updated_at', 'show_start_date', 'show_end_date'];
    public $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'country_id',
            'start_date',
            'end_date',
            'user_id',
            'type',
            'status'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function getShowCreatedAtAttribute()
    {
        if(!empty($this->created_at))
            return changeDateFormat($this->created_at, UserCustomFormat());
        return null;
    }

    public function getShowUpdatedAtAttribute()
    {
        if(!empty($this->updated_at))
            return changeDateFormat($this->updated_at, UserCustomFormat());
        return null;
    }

    public function getShowStartDateAttribute()
    {
        if(!empty($this->start_date))
            return changeDateFormat($this->start_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowEndDateAttribute()
    {
        if(!empty($this->end_date))
            return changeDateFormat($this->end_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    // use case this method is in to class App\Http\Resources\Application\V3\UserVisaHistoryResource
    // and just return a readable text to know about current object
    public function getReadableName($readable = false)
    {
        if ($this->type == CitizenshipConstant::TYPE_PERMANENT_RESIDENCY)
        {
            $name = $readable ? __('permanent residency') : CitizenshipConstant::TYPE_PERMANENT_RESIDENCY;
        }
        else
        {
            $name = $readable ? __('citizenship') : CitizenshipConstant::TYPE_CITIZENSHIP;
        }

        return $name;
    }

}
