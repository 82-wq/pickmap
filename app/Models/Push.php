<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Push
 *
 * @property int $id
 * @property string|null $pushdata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Push newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Push newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Push query()
 * @method static \Illuminate\Database\Eloquent\Builder|Push whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Push whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Push wherePushdata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Push whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Push extends Model
{
    use HasFactory;

    protected $guarded = [];
}
