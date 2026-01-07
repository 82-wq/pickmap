<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\CompanyInformationShareholder
 *
 * @property int $id
 * @property int $company_information_id
 * @property string|null $name
 * @property int|null $director
 * @property int|null $spouse
 * @property int|null $third_party
 * @property int|null $number_of_share
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\CompanyInformation|null $companyInformation
 * @method static \Database\Factories\CompanyInformationShareholderFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder query()
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereCompanyInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereDirector($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereNumberOfShare($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereSpouse($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereThirdParty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CompanyInformationShareholder whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CompanyInformationShareholder extends Model
{
    use HasFactory;
    protected $table = 'company_information_shareholders';
    public $guarded = [];
    protected $fillable = [
        'company_information_id',
        'name',
        'director',
        'spouse',
        'third_party',
        'main_applicant_188',
        'number_of_share',
    ];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'company_information_id',
            'name',
            'director',
            'spouse',
            'third_party',
            'main_applicant_188',
            'number_of_share',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public function companyInformation()
    {
        return $this->belongsTo(CompanyInformation::class,'company_information_id');
    }
}
