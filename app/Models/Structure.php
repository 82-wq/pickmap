<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;


/**
 * App\Models\Structure
 *
 * @property int $id
 * @property int $group_id
 * @property int $parent_id
 * @property int $mission_id
 * @property int|null $form_id
 * @property int|null $position
 * @property string $for
 * @property int|null $expert_id
 * @property int $automatic_confirmation
 * @property int|null $structure_label_id
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\UserStructure|null $amount
 * @property-read Collection<int, Structure> $children
 * @property-read int|null $children_count
 * @property-read Collection<int, Structure> $childrenAdmin
 * @property-read int|null $children_admin_count
 * @property-read Collection<int, Structure> $childrenClient
 * @property-read int|null $children_client_count
 * @property-read \App\Models\User|null $expert
 * @property-read \App\Models\Form|null $form
 * @property-read \App\Models\Group|null $group
 * @property-read \App\Models\Mission|null $mission
 * @property-read Structure|null $parent
 * @property-read \App\Models\structureLabel|null $structure_label
 * @method static Builder|Structure newModelQuery()
 * @method static Builder|Structure newQuery()
 * @method static Builder|Structure query()
 * @method static Builder|Structure whereAutomaticConfirmation($value)
 * @method static Builder|Structure whereExpertId($value)
 * @method static Builder|Structure whereFor($value)
 * @method static Builder|Structure whereFormId($value)
 * @method static Builder|Structure whereGroupId($value)
 * @method static Builder|Structure whereId($value)
 * @method static Builder|Structure whereMissionId($value)
 * @method static Builder|Structure whereParentId($value)
 * @method static Builder|Structure wherePosition($value)
 * @method static Builder|Structure whereStructureLabelId($value)
 * @mixin Eloquent
 */
class Structure extends Model
{

    protected $table = 'structures';

    public $timestamps = false;

    protected $guarded = [];

    protected $with = [];


    public static function columns(array $array = [])
    {
        $columns = ['group_id','parent_id', 'mission_id','form_id', 'position','for','expert_id','automatic_confirmation'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * @return HasMany
     */
    public function children()
    {
        return $this->hasMany(Structure::class, 'parent_id', 'id');
    }


    /**
     * @return HasMany
     */
    public function childrenClient()
    {
        return $this->hasMany(Structure::class, 'parent_id', 'id')->where('for','client');
    }


    /**
     * @return HasMany
     */
    public function childrenAdmin()
    {
        return $this->hasMany(Structure::class, 'parent_id', 'id')->where('for','admin');
    }

    /**
     * @return BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(Structure::class, 'parent_id', 'id');
    }

    /**
     * @return HasOne
     */
    public function amount()
    {
        return $this->hasOne(UserStructure::class);
    }

    public function structure_label()
    {
        return $this->belongsTo(structureLabel::class,'structure_label_id');
    }


    /**
     * @return BelongsTo
     */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return BelongsTo
     */
    public function mission()
    {
        return $this->belongsTo(Mission::class);
    }

    /**
     * @return BelongsTo
     */
    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    /**
     * @return BelongsTo
     */
    public function expert()
    {
        return $this->belongsTo(User::class , 'expert_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name'])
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
        return $q;
    }
}
