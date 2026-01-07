<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Activitylog\Models\Activity;

/**
 * Class NoteBook
 * This is the model class for table "notebooks"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int                        $visa_id
 * @property string|null                $text
 * @property int|null                   $expert_id
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read User|null             $expert
 * @property-read User                  $user
 * @property-read Visa                  $visa
 * @method static Builder|NoteBook newModelQuery()
 * @method static Builder|NoteBook newQuery()
 * @method static Builder|NoteBook query()
 * @method static Builder|NoteBook whereApplyId($value)
 * @method static Builder|NoteBook whereCreatedAt($value)
 * @method static Builder|NoteBook whereExpertId($value)
 * @method static Builder|NoteBook whereId($value)
 * @method static Builder|NoteBook whereText($value)
 * @method static Builder|NoteBook whereUpdatedAt($value)
 * @method static Builder|NoteBook whereUserId($value)
 * @method static Builder|NoteBook whereVisaId($value)
 * @mixin Eloquent
 */
class NoteBook extends Model
{
    protected $table = 'notebooks';

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['apply_id', 'user_id', 'visa_id', 'text', 'expert_id'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }

    public function expert()
    {
        return $this->belongsTo(User::class, 'expert_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['address', 'note'])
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
        if ($request->is_chunk_apply) {
            $q->whereIn('user_id', $request->chunk_list_user_ids);
        }
        if (!empty($request->user_id)) {
            $q->where('user_id', $request->user_id);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        return $q;
    }
}
