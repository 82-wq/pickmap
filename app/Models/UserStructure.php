<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;


/**
 * App\Models\UserStructure
 *
 * @property int $id
 * @property int|null $apply_id
 * @property int $user_id
 * @property int $structure_id
 * @property string $value
 * @property string $status
 * @property int|null $error_id
 * @property string|null $note
 * @property int|null $created_id
 * @property int|null $updated_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\User|null $createdUser
 * @property-read \App\Models\Error|null $error
 * @property-read \App\Models\Structure|null $structure
 * @property-read \App\Models\User|null $updatedUser
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|UserStructure newModelQuery()
 * @method static Builder|UserStructure newQuery()
 * @method static Builder|UserStructure query()
 * @method static Builder|UserStructure whereApplyId($value)
 * @method static Builder|UserStructure whereCreatedAt($value)
 * @method static Builder|UserStructure whereCreatedId($value)
 * @method static Builder|UserStructure whereErrorId($value)
 * @method static Builder|UserStructure whereId($value)
 * @method static Builder|UserStructure whereNote($value)
 * @method static Builder|UserStructure whereStatus($value)
 * @method static Builder|UserStructure whereStructureId($value)
 * @method static Builder|UserStructure whereUpdatedAt($value)
 * @method static Builder|UserStructure whereUpdatedId($value)
 * @method static Builder|UserStructure whereUserId($value)
 * @method static Builder|UserStructure whereValue($value)
 * @mixin Eloquent
 */
class UserStructure extends Model
{

    protected $table = 'user_structure';

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['apply_id','user_id','visa_id', 'structure_id', 'value', 'status', 'note'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    /**
     * @return BelongsTo
     */
    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }

    /**
     * @return BelongsTo
     */
    public function structure()
    {
        return $this->belongsTo(Structure::class);
    }

    /**
     * @return BelongsTo
     */
    public function error()
    {
        return $this->belongsTo(Error::class);
    }


    /**
     * @return BelongsTo
     */
    public function createdUser()
    {
        return $this->belongsTo(User::class,'created_id','id');
    }

    /**
     * @return BelongsTo
     */
    public function updatedUser()
    {
        return $this->belongsTo(User::class,'updated_id','id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['value', 'note'])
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
            $q->whereIn('apply_id', $request->chunk_list_apply_ids);
        }
        if (!empty($request->apply_id)) {
            $q = $q->where('apply_id', $request->apply_id);
        }
        if (!empty($request->user_id)) {
            $q = $q->where('user_id', $request->user_id);
        }
        if (!empty($request->visa_id)) {
            $q = $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->status)) {
            $q = $q->where('status', $request->status);
        }
//        if (!empty($request->item_id)){
//            $itemId  = $request->item_id;
//            $itemIds = Item::where(['itemable_type'=>'App\Models\Visa','itemable_id'=>$request->visa_id])
//                ->where(function (Builder $q) use ($itemId) {
//                    $q->where('id',$itemId);
//                    $q->orWhere('parent_id',$itemId);
//                })->pluck('id')->toArray();
//            $q = $q->whereIn('item_id', $itemIds);
//        }
//        elseif (!empty($request->parent_id)) {
//            $parentIds = Item::where(['itemable_type'=>'App\Models\Visa','itemable_id'=>$request->visa_id,'parent_id'=>$request->parent_id])->pluck('id')->toArray();
//            $itemIds = Item::where(['itemable_type'=>'App\Models\Visa','itemable_id'=>$request->visa_id])->whereIn('parent_id',$parentIds)->pluck('id')->toArray();
//            $q = $q->whereIn('item_id', array_merge($itemIds,$parentIds));
//        }
        return $q;
    }
}
