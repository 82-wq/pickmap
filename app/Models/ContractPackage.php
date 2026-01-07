<?php

namespace App\Models;

use App\Constants\RoleConstant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * App\Models\ContractPackage
 *
 * @property int $id
 * @property int|null $visa_id
 * @property string|null $fa_name
 * @property string|null $en_name
 * @property string|null $description
 * @property int|null $fivex_credit_amount
 * @property string|null $packages_image
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Apply> $apply
 * @property-read int|null $apply_count
 * @property-read mixed $packages_image_url
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\ContractPackageFactory factory(...$parameters)
 * @method static Builder|ContractPackage newModelQuery()
 * @method static Builder|ContractPackage newQuery()
 * @method static Builder|ContractPackage query()
 * @method static Builder|ContractPackage whereCreatedAt($value)
 * @method static Builder|ContractPackage whereDescription($value)
 * @method static Builder|ContractPackage whereEnName($value)
 * @method static Builder|ContractPackage whereFaName($value)
 * @method static Builder|ContractPackage whereFivexCreditAmount($value)
 * @method static Builder|ContractPackage whereId($value)
 * @method static Builder|ContractPackage wherePackagesImage($value)
 * @method static Builder|ContractPackage whereUpdatedAt($value)
 * @method static Builder|ContractPackage whereVisaId($value)
 * @mixin \Eloquent
 */
class ContractPackage extends Model
{
    use HasFactory;

    protected $table = 'contract_packages';
    protected $guarded = [];
//    protected $appends = ['packages_image_url',];

    public static function columns(array $array = [])
    {
        $columns = [
            'visa_id',
//            'fa_name',
            'en_name',
            'description',
//            'fivex_credit_amount',
//            'packages_image'
        ];
        if (!empty($array[0]))
            $columns = array_merge($columns, $array);

        return $columns;
    }

//    public function getPackagesImageUrlAttribute()
//    {
//        if(!empty($this->packages_image))
//            return url($this->packages_image);
//        return null;
//    }

    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
    }

    public function apply()
    {
        return $this->hasMany(Apply::class, 'contract_package_id');
    }


    public static function WhereLike($keyword = '', $columns = [ 'en_name'])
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
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        return $q;
    }
}
