<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\CompanyInformation
 *
 * @property int $id
 * @property int $business_information_id
 * @property string|null $name
 * @property string|null $abn
 * @property string|null $registration_date
 * @property int|null $number_of_shares
 * @property string|null $business_activity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BusinessInformation|null $businessInformation
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CompanyInformationShareholder> $companyInformationShareholders
 * @property-read int|null $company_information_shareholders_count
 * @property-read mixed $show_registration_date
 * @method static \Database\Factories\CompanyInformationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation query()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereAbn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereBusinessActivity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereBusinessInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereNumberOfShares($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereRegistrationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CompanyInformation extends Model
{
    use HasFactory;
    protected $table = 'company_information';
    public $guarded = [];
    protected $with = ['companyInformationShareholders'];
    protected $fillable = [
        'business_information_id',
        'name',
        'abn',
        'registration_date',
        'number_of_shares',
        'business_activity',
    ];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'business_information_id',
            'name',
            'abn',
            'registration_date',
            'number_of_shares',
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

    public function companyInformationShareholders()
    {
        return $this->hasMany(CompanyInformationShareholder::class);
    }

}
