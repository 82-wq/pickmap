<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\structureLabel
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $en_title
 * @property-read mixed $full_name
 * @method static \Database\Factories\structureLabelFactory factory(...$parameters)
 * @method static Builder|structureLabel newModelQuery()
 * @method static Builder|structureLabel newQuery()
 * @method static Builder|structureLabel query()
 * @method static Builder|structureLabel whereEnTitle($value)
 * @method static Builder|structureLabel whereId($value)
 * @method static Builder|structureLabel whereTitle($value)
 * @mixin \Eloquent
 */
class structureLabel extends Model
{
    use HasFactory;
    protected $table = 'structure_labels';

    public $timestamps = false;

    protected $guarded = [];

    protected $with = [];


    public static function columns(array $array = [])
    {
        $columns = ['title', 'en_title'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['full_name'];

    public function getFullNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'en') {
            $fullName = $this->en_title;
        } else {
            $fullName = $this->title;

        }
        return $fullName;
    }


    public static function WhereLike($keyword = '', $columns = ['title','en_title'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }

}
