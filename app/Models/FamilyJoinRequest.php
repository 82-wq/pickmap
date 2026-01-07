<?php

namespace App\Models;


/**
 * App\Models\FamilyJoinRequest
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property int|null $related_user_id
 * @property string $relation_type
 * @property string|null $national_code
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $gender
 * @property string $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $relatedUser
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereNationalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereRelatedUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereRelationType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FamilyJoinRequest whereUserId($value)
 * @mixin \Eloquent
 */
class FamilyJoinRequest extends Model
{

    protected $table = 'family_join_requests';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'type',
            'related_user_id',
            'relation_type',
            'national_code',
            'first_name',
            'last_name',
            'gender',
            'status'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];



    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function relatedUser(){
        return $this->belongsTo(User::class, 'related_user_id');
    }

}
