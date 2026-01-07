<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

/**
 * Class UserDeviceToken
 * Only for firebase token - only for panel users;
 *
 * @package App\Models
 * @property int    id
 * @property int    user_id
 * @property string token
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\UserDeviceTokenFactory factory(...$parameters)
 * @method static Builder|UserDeviceToken newModelQuery()
 * @method static Builder|UserDeviceToken newQuery()
 * @method static Builder|UserDeviceToken query()
 * @method static Builder|UserDeviceToken whereId($value)
 * @method static Builder|UserDeviceToken whereToken($value)
 * @method static Builder|UserDeviceToken whereUserId($value)
 * @mixin \Eloquent
 */
class UserDeviceToken extends Model
{
    use HasFactory;
    protected $table = 'user_device_token';
	protected $guarded = [];

	public $timestamps = false;

	public static function columns(array $array = [])
	{
		$columns = [
		    'user_id',
            'token',
        ];
		if (!empty($array[0])) {
			$columns = array_merge($columns, $array);
		}
		return $columns;
	}

    public $appends = [];

	public function user()
	{
		return $this->belongsTo(User::class,'user_id');
	}


    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['token'])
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
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        return $q;
    }
}
