<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\DependentCertificateChange
 *
 * @property int $id
 * @property int $user_id
 * @property int $dependent_id
 * @property string $type
 * @property string|null $change_at
 * @property string|null $old
 * @property string|null $new
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Dependent|null $dependent
 * @property-read string|null $show_change_at
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\DependentCertificateChangeFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange query()
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereChangeAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereDependentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereNew($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereOld($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DependentCertificateChange whereUserId($value)
 * @mixin \Eloquent
 */
class DependentCertificateChange extends Model
{
    use HasFactory;

    protected $guarded = [];

    const TYPE_CHANGES = ['first_name', 'last_name', 'birth_date'];

    public $appends = [
        'show_change_at',
    ];

    /**
     * @return string|null
     */
    public function getShowChangeAtAttribute()
    {
        return changeDateFormat($this->change_at, UserCustomFormat());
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
