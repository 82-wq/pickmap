<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Error
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $en_name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Form> $forms
 * @property-read int|null $forms_count
 * @property-read string $full_name
 * @method static \Database\Factories\ErrorFactory factory(...$parameters)
 * @method static Builder|Error newModelQuery()
 * @method static Builder|Error newQuery()
 * @method static Builder|Error query()
 * @method static Builder|Error whereEnName($value)
 * @method static Builder|Error whereId($value)
 * @method static Builder|Error whereName($value)
 * @mixin \Eloquent
 */
class Error extends Model
{

    use HasFactory;

    protected $table = 'errors';

    public $timestamps = false;

    protected $guarded = [];

    protected $fillable = ['name','en_name'];

    public static function columns(array $array = [])
    {
        $columns = ['name', 'en_name'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }
    public $appends = ['full_name'];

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
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function forms()
    {
        return $this->belongsToMany(Form::class,'form_error', 'error_id', 'form_id');
    }




    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name', 'en_name'])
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
        if (!empty($request->sort)) {
            $q->orderBy('id', $request->sort);
        }
        if (!empty($request->limit)) {
            $q->limit($request->limit);
        }
        return $q;
    }
}
