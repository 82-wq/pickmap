<?php

namespace App\Models;

use Eloquent;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;


/**
 * App\Models\Group
 *
 * @property int $id
 * @property string|null $image
 * @property string|null $name
 * @property string|null $en_name
 * @property string|null $abbreviation
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read Collection<int, \App\Models\Apply> $apply
 * @property-read int|null $apply_count
 * @property-read \Illuminate\Contracts\Routing\UrlGenerator|string $image_url
 * @property-read Collection<int, \App\Models\Structure> $structureAdmins
 * @property-read int|null $structure_admins_count
 * @property-read Collection<int, \App\Models\Structure> $structureClients
 * @property-read int|null $structure_clients_count
 * @property-read Collection<int, \App\Models\Structure> $structures
 * @property-read int|null $structures_count
 * @property-read Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\GroupFactory factory(...$parameters)
 * @method static Builder|Group newModelQuery()
 * @method static Builder|Group newQuery()
 * @method static Builder|Group query()
 * @method static Builder|Group whereAbbreviation($value)
 * @method static Builder|Group whereEnName($value)
 * @method static Builder|Group whereId($value)
 * @method static Builder|Group whereImage($value)
 * @method static Builder|Group whereName($value)
 * @mixin Eloquent
 */
class Group extends Model
{

    use HasFactory;
    protected $table = 'groups';

    public $timestamps = false;

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['image','name', 'en_name', 'abbreviation'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $hidden = [];

    public $appends = ['image_url'];


    /**
     * @return UrlGenerator|string
     */
    public function getImageUrlAttribute()
    {
        return !empty($this->image) ? url('/') . '/' . $this->image : url('/assets/images/placeholder.png');
    }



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
        return $this->hasMany(Structure::class)->where('parent_id',0)->where('for','client')->orderBy('position', 'ASC');
    }

    /**
     * @return HasMany
     */
    public function structureAdmins()
    {
        return $this->hasMany(Structure::class)->where('parent_id',0)->where('for','admin')->orderBy('position', 'ASC');
    }


    /**
     * @return BelongsToMany
     */
    public function visas()
    {
        return $this->belongsToMany(Visa::class,'visa_group','group_id','visa_id');
    }

    /**
     * @return BelongsToMany
     */
    public function apply()
    {
        return $this->belongsToMany(Apply::class,'apply_group','group_id','apply_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name', 'en_name', 'abbreviation'])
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
        if (!empty($request->visa_id)) {
            $visa_id = $request->visa_id;
            $q->whereHas('visas' ,function ($query) use ($visa_id) {
                $query->where('visa_id',$visa_id);
            });
        }
        if (!empty($request->search['value'])) {
            $keyword = $request->search['value'];
            $columnsLike = ['name', 'en_name', 'abbreviation'];
            $q->where(function (Builder $q) use ($keyword, $columnsLike) {
                foreach ($columnsLike as $column) {
                    $q->orWhere($column, 'LIKE', "%{$keyword}%");
                }
            });
        }
        return $q;
    }

}
