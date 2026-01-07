<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Chat
 * This is the model class for table "chats"
 *
 * @property int                        $id
 * @property string|null                $model_name
 * @property string|null                $symbol
 * @property string|null                $name
 * @property string|null                $en_name
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @method static Builder|Chat newModelQuery()
 * @method static Builder|Chat newQuery()
 * @method static Builder|Chat query()
 * @method static Builder|Chat whereId($value)
 * @method static Builder|Chat whereCreatedAt($value)
 * @method static Builder|Chat whereUpdatedAt($value)
 * @property \Illuminate\Support\Collection|null $other
 * @property int|null $sort
 * @property-read Collection<int, \App\Models\Document> $documents
 * @property-read int|null $documents_count
 * @property-read string $full_name
 * @property-read Collection<int, \App\Models\Lineup> $lineup
 * @property-read int|null $lineup_count
 * @property-read Collection<int, \App\Models\Template> $template
 * @property-read int|null $template_count
 * @property-read Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\CategoryFactory factory(...$parameters)
 * @method static Builder|Category whereEnName($value)
 * @method static Builder|Category whereModelName($value)
 * @method static Builder|Category whereName($value)
 * @method static Builder|Category whereOther($value)
 * @method static Builder|Category whereSort($value)
 * @method static Builder|Category whereSymbol($value)
 * @mixin Eloquent
 */
class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'other' => 'collection',
    ];

    public static function columns()
    {
        $columns = ['model_name', 'symbol', 'name', 'en_name', 'other','sort'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    public $appends = ['full_name'];

    /**
     * @return HasMany
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * @return HasMany
     */
    public function lineup()
    {
        return $this->hasMany(Lineup::class,'category_id');
    }

    /**
     * @return HasMany
     */
    public function template()
    {
        return $this->hasMany(Template::class,'category_id');
    }

    /**
     * @return string
     */
    public function getFullNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa') {
            $fullName = $this->name;
        }
        else {
            $fullName = $this->en_name;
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
    public static function WhereLike($keyword = '', $columns = ['symbol', 'name', 'en_name'])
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
        if ($request->symbol) {
            $q->whereIn('symbol', $request->symbol);
        }
        return $q;
    }

    public function visas()
    {
        return $this->belongsToMany(Visa::class,'visa_category','category_id', 'visa_id');
    }

}
