<?php

namespace App\Models;

use App\Models\IntroductionReward;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\RewardedVisas
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, IntroductionReward> $rewards
 * @property-read int|null $rewards_count
 * @method static \Database\Factories\RewardedVisasFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas plucked()
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas query()
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RewardedVisas whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class RewardedVisas extends Model
{
    use HasFactory;

    protected $table = 'rewarded_visas';

    protected $fillable = ['name'];

    public function rewards()
    {
        return $this->belongsToMany(IntroductionReward::class,'rewardable_visas');
    }

    public function hasAnyReward()
    {
        return $this->rewards()->exists();
    }

    public function scopePlucked($query)
    {
        return $query->get()->pluck('name','id')->toArray();
    }
}
