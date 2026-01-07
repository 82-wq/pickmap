<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;


/**
 * App\Models\Mission
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $en_name
 * @property string|null $text_md5
 * @property string|null $hash_md5
 * @property string|null $en_text_md5
 * @property string|null $en_hash_md5
 * @property string|null $description
 * @property string|null $en_description
 * @property string|null $link
 * @property int|null $old_id
 * @property int $is_head
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read string $full_name
 * @property-read Collection<int, \App\Models\Structure> $structureAdmin
 * @property-read int|null $structure_admin_count
 * @property-read Collection<int, \App\Models\Structure> $structureClients
 * @property-read int|null $structure_clients_count
 * @property-read Collection<int, \App\Models\Structure> $structures
 * @property-read int|null $structures_count
 * @method static Builder|Mission newModelQuery()
 * @method static Builder|Mission newQuery()
 * @method static Builder|Mission query()
 * @method static Builder|Mission whereDescription($value)
 * @method static Builder|Mission whereEnDescription($value)
 * @method static Builder|Mission whereEnHashMd5($value)
 * @method static Builder|Mission whereEnName($value)
 * @method static Builder|Mission whereEnTextMd5($value)
 * @method static Builder|Mission whereHashMd5($value)
 * @method static Builder|Mission whereId($value)
 * @method static Builder|Mission whereIsHead($value)
 * @method static Builder|Mission whereLink($value)
 * @method static Builder|Mission whereName($value)
 * @method static Builder|Mission whereOldId($value)
 * @method static Builder|Mission whereTextMd5($value)
 * @mixin Eloquent
 */
class Mission extends Model
{

    protected $table = 'missions';

    public $timestamps = false;

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['name','en_name', 'description','en_description', 'link','is_head'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }
    public $appends = ['full_name'];


    /**
     * @return HasMany
     */
    public function structures()
    {
        return $this->hasMany(Structure::class);
    }

    /**
     * @return HasMany
     */
    public function structureClients()
    {
        return $this->hasMany(Structure::class)->where('for','client')->orderBy('position', 'ASC');
        //->where('parent_id',0)
    }

    /**
     * @return HasMany
     */
    public function structureAdmin()
    {
        return $this->hasMany(Structure::class)->where('for','admin')->where('parent_id',0)->orderBy('position', 'ASC');
    }

    /**
     * @return string
     */
    public function getFullNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'en') {
            $fullName = $this->en_name;
        }
        else {
            $fullName = $this->name;
        }
        return $fullName;
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name','en_name', 'description','en_description', 'link'])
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
        if (!empty($request->is_head)) {
            $q->where('is_head', $request->is_head);
        }
        return $q;
    }
}
