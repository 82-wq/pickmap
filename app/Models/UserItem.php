<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class UserItem
 * This is the model class for table "user_item"
 *
 * @property int                        $id
 * @property int                        $user_id
 * @property int                        $item_id
 * @property string|null                $value
 * @property string                     $status
 * @property string|null                $note
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_updated_at
 * @property-read mixed                 $status_fa
 * @property-read Item                  $item
 * @property-read User                  $user
 * @method static Builder|UserItem newModelQuery()
 * @method static Builder|UserItem newQuery()
 * @method static Builder|UserItem query()
 * @method static Builder|UserItem whereCreatedAt($value)
 * @method static Builder|UserItem whereId($value)
 * @method static Builder|UserItem whereItemId($value)
 * @method static Builder|UserItem whereNote($value)
 * @method static Builder|UserItem whereStatus($value)
 * @method static Builder|UserItem whereUpdatedAt($value)
 * @method static Builder|UserItem whereUserId($value)
 * @method static Builder|UserItem whereValue($value)
 * @property int|null $apply_id
 * @property int|null $visa_id
 * @property string $for
 * @property-read \App\Models\Apply|null $apply
 * @property-read mixed $show_value
 * @property-read \App\Models\Visa|null $visa
 * @method static Builder|UserItem whereApplyId($value)
 * @method static Builder|UserItem whereFor($value)
 * @method static Builder|UserItem whereVisaId($value)
 * @mixin Eloquent
 */
class UserItem extends Model
{
    protected $connection = 'mysqlOld';

    protected $table = 'user_item';

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['apply_id','user_id','visa_id', 'item_id', 'value', 'status', 'note','for'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['show_value','status_fa', 'show_created_at', 'show_updated_at'];

    public function getStatusFaAttribute()
    {
        $groups = ['waiting' => 'در انتظار تایید', 'accepted' => 'تایید', 'notAccepted' => 'عدم تایید'];
        return isset($groups[$this->status]) ? $groups[$this->status] : null;
    }

    public function getShowValueAttribute()
    {
        $item = $this->item;
        if ($item->type == 'file'){
            $value = $this->fileManagerButton(url($this->value));
        }
        elseif ($item->more_info == 1 || $item->type == 'checkbox'){
            $value = $this->value == 1 ? $this->makeSpan('Done','text') : $this->makeSpan('No','text');
        }
        elseif ($item->type == 'date'){
            $date = $this->value.' 00:00:00';
            $value = changeDateFormat($date, UserCustomFormat());
        }
        else{
            $value = $this->value;
        }
        return $value;
    }

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        return changeDateFormat($this->created_at, UserCustomFormat());
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return changeDateFormat($this->updated_at, UserCustomFormat());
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
    public function item()
    {
        return $this->belongsTo(Item::class);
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
        if (!empty($request->for)) {
            $q = $q->where('for', $request->for);
        }
        if (!empty($request->status)) {
            $q = $q->where('status', $request->status);
        }
        if (!empty($request->item_id)){
            $itemId  = $request->item_id;
            $itemIds = Item::where(['itemable_type'=>'App\Models\Visa','itemable_id'=>$request->visa_id])
                ->where(function (Builder $q) use ($itemId) {
                    $q->where('id',$itemId);
                    $q->orWhere('parent_id',$itemId);
                })->pluck('id')->toArray();
            $q = $q->whereIn('item_id', $itemIds);
        }
        elseif (!empty($request->parent_id)) {
            $parentIds = Item::where(['itemable_type'=>'App\Models\Visa','itemable_id'=>$request->visa_id,'parent_id'=>$request->parent_id])->pluck('id')->toArray();
            $itemIds = Item::where(['itemable_type'=>'App\Models\Visa','itemable_id'=>$request->visa_id])->whereIn('parent_id',$parentIds)->pluck('id')->toArray();
            $q = $q->whereIn('item_id', array_merge($itemIds,$parentIds));
        }
        return $q;
    }
}
