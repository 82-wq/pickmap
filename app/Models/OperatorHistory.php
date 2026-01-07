<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\OperatorHistory
 *
 * @property int $id
 * @property int|null $operator_id
 * @property int $apply_id
 * @property int $changed_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereChangedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OperatorHistory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class OperatorHistory extends Model
{
    use HasFactory;

    protected $table = 'operator_histories';

    protected $guarded = [] ;
}
