<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\BusinessNameInformation
 *
 * @property int $id
 * @property int $business_information_id
 * @property string|null $name
 * @property int|null $have_registration_name
 * @property string|null $registration_date
 * @property string|null $company_name
 * @property string|null $principal_place_of_business
 * @property string|null $business_activity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BusinessInformation|null $businessInformation
 * @property-read mixed $show_registration_date
 * @method static \Database\Factories\BusinessNameInformationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation query()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereBusinessActivity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereBusinessInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereHaveRegistrationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation wherePrincipalPlaceOfBusiness($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereRegistrationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessNameInformation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class BusinessNameInformation extends Model
{
    use HasFactory;
    protected $table = 'business_name_information';
    public $guarded = [];
    protected $fillable = [
        'business_information_id',
        'name',
        'have_registration_name',
        'registration_date',
        'company_name',
        'principal_place_of_business',
        'business_activity',
    ];

    public static function columns(array $array = []) : array
    {
        $columns =  [
            'business_information_id',
            'name',
            'have_registration_name',
            'registration_date',
            'company_name',
            'principal_place_of_business',
            'business_activity',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $appends = [
      'show_registration_date',
    ];

    public function getShowRegistrationDateAttribute()
    {
        if(!empty($this->registration_date))
            return changeDateFormat($this->registration_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function businessInformation()
    {
        return $this->belongsTo(BusinessInformation::class,'business_information_id');
    }
}
