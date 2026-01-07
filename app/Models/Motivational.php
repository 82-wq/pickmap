<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Motivational
 * This is the model class for table "motivational"
 *
 * @property int                        $id
 * @property string                     $sentence
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @method static Builder|Motivational newModelQuery()
 * @method static Builder|Motivational newQuery()
 * @method static Builder|Motivational query()
 * @method static Builder|Motivational whereCreatedAt($value)
 * @method static Builder|Motivational whereId($value)
 * @method static Builder|Motivational whereSentence($value)
 * @method static Builder|Motivational whereUpdatedAt($value)
 * @property string|null $en_sentence
 * @method static Builder|Motivational whereEnSentence($value)
 * @mixin Eloquent
 */
class Motivational extends Model
{

    protected $table = 'motivational';

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['sentence','en_sentence'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['sentence','en_sentence'])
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
