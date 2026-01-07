<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\CertificateVisa
 *
 * @property int $id
 * @property int $certificate_id
 * @property int $visa_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\Certificate|null $certificate
 * @property-read \App\Models\Visa|null $visa
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa query()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereCertificateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateVisa whereVisaId($value)
 * @mixin \Eloquent
 */
class CertificateVisa extends Model
{
    protected $table = 'certificate_visa';

    protected $guarded = [];

    protected $casts = [];

    public static function columns()
    {
        $columns = [
            'certificate_id',
            'visa_id',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $with = ['visa'];

    /**
     * @return BelongsTo
     */
    public function certificate()
    {
        return $this->belongsTo(Certificate::class,'certificate_id');
    }
    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class,'visa_id')->select(['id','name','type','image']);
    }

}
