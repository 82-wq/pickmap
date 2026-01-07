<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\ApplyFamily
 *
 * @property int $id
 * @property int $apply_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApplyFamily whereUserId($value)
 * @mixin \Eloquent
 */
class ApplyFamily extends Model
{
    use HasFactory;
    protected $table = 'apply_family';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function apply()
    {
        return $this->belongsTo(Apply::class, 'apply_id');
    }

}
