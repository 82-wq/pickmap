<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\BusinessStartOperating
 *
 * @property int $id
 * @property int $business_information_id
 * @property string|null $business_start_operating
 * @property string|null $first_sale_date
 * @property string|null $proposed_starting_date_of_the_first_year
 * @property string|null $company_name
 * @property string|null $business_activity
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BusinessInformation|null $businessInformation
 * @property-read mixed $show_business_start_operating
 * @property-read mixed $show_first_sale_date
 * @property-read mixed $show_proposed_starting_date_of_the_first_year
 * @method static \Database\Factories\BusinessStartOperatingFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating query()
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereBusinessActivity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereBusinessInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereBusinessStartOperating($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereFirstSaleDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereProposedStartingDateOfTheFirstYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BusinessStartOperating whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class BusinessStartOperating extends Model
{
    use HasFactory;
    protected $table = 'business_start_operating';
    public $guarded = [];
    protected $fillable = [
        'business_information_id',
        'business_start_operating',
        'settlement_date',
        'first_sale_date',
        'proposed_starting_date_of_the_first_year',
        'starting_the_first_year_of_business_date',
        'starting_the_second_year_of_business_date',
        'company_name',
        'business_activity',
        'description',
    ];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'business_information_id',
            'business_start_operating',
            'settlement_date',
            'first_sale_date',
            'proposed_starting_date_of_the_first_year',
            'starting_the_first_year_of_business_date',
            'starting_the_second_year_of_business_date',
            'company_name',
            'business_activity',
            'description',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $appends = [
        'show_settlement_date',
        'show_business_start_operating',
        'show_first_sale_date',
        'show_proposed_starting_date_of_the_first_year',
        'show_starting_the_first_year_of_business_date',
        'show_starting_the_second_year_of_business_date',
    ];

    public function getShowStartingTheFirstYearOfBusinessDateAttribute()
    {
        if(!empty($this->starting_the_first_year_of_business_date))
            return changeDateFormat($this->starting_the_first_year_of_business_date, UserCustomFormat(),'Y-m-d');
        return null;
    } public function getShowStartingTheSecondYearOfBusinessDateAttribute()
    {
        if(!empty($this->starting_the_second_year_of_business_date))
            return changeDateFormat($this->starting_the_second_year_of_business_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowSettlementDateAttribute()
    {
        if(!empty($this->settlement_date))
            return changeDateFormat($this->settlement_date, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function getShowBusinessStartOperatingAttribute()
    {
        if(!empty($this->business_start_operating))
            return changeDateFormat($this->business_start_operating, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowFirstSaleDateAttribute()
    {
        if(!empty($this->first_sale_date))
            return changeDateFormat($this->first_sale_date, UserCustomFormat(),'Y-m-d');
        return null;
    }
    public function getShowProposedStartingDateOfTheFirstYearAttribute()
    {
        if(!empty($this->proposed_starting_date_of_the_first_year))
            return changeDateFormat($this->proposed_starting_date_of_the_first_year, UserCustomFormat(),'Y-m-d');
        return null;
    }

    public function businessInformation()
    {
        return $this->belongsTo(BusinessInformation::class,'business_information_id');
    }
}
