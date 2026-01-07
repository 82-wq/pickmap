<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Spatie\Activitylog\Models\Activity;

/**
 * Class Address
 * This is the model class for table "addresses"
 *
 * @property int                        $id
 * @property int|null                   $user_id
 * @property string                     $token
 * @property string|null                $note
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property mixed|null                 $expired_at
 * @property-read User|null             $user
 * @method static Builder|UserLoginToken newModelQuery()
 * @method static Builder|UserLoginToken newQuery()
 * @method static Builder|UserLoginToken query()
 * @method static Builder|UserLoginToken whereCreatedAt($value)
 * @method static Builder|UserLoginToken whereId($value)
 * @method static Builder|UserLoginToken whereUpdatedAt($value)
 * @method static Builder|UserLoginToken whereUserId($value)
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @method static Builder|UserLoginToken whereExpiredAt($value)
 * @method static Builder|UserLoginToken whereToken($value)
 * @mixin Eloquent
 */
class UserLoginToken extends Model
{
    use HasFactory;
    protected $table='user_login_tokens';
    protected $guarded = [];

    protected $fillable = ['expired_at','used_at'];
    public static function columns(array $array = [])
    {
        $columns = ['user_id','operator_id','token','expired_at','used_at'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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
        if ($request->is_chunk_apply) {
            $q->whereIn('user_id', $request->chunk_list_user_ids);
        }

        return $q;
    }
}
