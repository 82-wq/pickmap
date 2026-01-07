<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Campus
 *
 * @property int $id
 * @property int|null $institute_id
 * @property string|null $name
 * @property string|null $min_cost_dorm
 * @property string|null $max_cost_dorm
 * @property string|null $number_of_weeks
 * @property string|null $slug
 * @property string|null $other_details
 * @property string|null $create_user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property string|null $uuid
 * @property-read \App\Models\Institute|null $institute
 * @method static \Illuminate\Database\Eloquent\Builder|Campus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Campus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Campus query()
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereCreateUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereInstituteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereMaxCostDorm($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereMinCostDorm($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereNumberOfWeeks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereOtherDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campus whereUuid($value)
 * @mixin \Eloquent
 */
class Campus extends Model
{
    use HasFactory;

    protected $table = 'campuses';
    protected $guarded = [];


    public function institute()
    {
        return $this->belongsTo(Institute::class);
    }

}
