<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Label
 * This is the model class for table "labels"
 *
 * @property int                        $id
 * @property int                        $visa_id
 * @property string                     $name
 * @property string                     $bg_color
 * @property int                        $position
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read mixed                 $full_name
 * @property-read mixed                 $text_color
 * @property-read Visa                  $visa
 * @method static Builder|Label newModelQuery()
 * @method static Builder|Label newQuery()
 * @method static Builder|Label query()
 * @method static Builder|Label whereBgColor($value)
 * @method static Builder|Label whereId($value)
 * @method static Builder|Label whereName($value)
 * @method static Builder|Label wherePosition($value)
 * @method static Builder|Label whereVisaId($value)
 * @property string|null $en_name
 * @property int|null $parent_id
 * @property int|null $step_duration
 * @property int|null $show_for_client
 * @property-read Collection<int, \App\Models\Apply> $apply
 * @property-read int|null $apply_count
 * @property-read Collection<int, \App\Models\ApplyLabelDuration> $applyLabelDuration
 * @property-read int|null $apply_label_duration_count
 * @property-read mixed $auto_text_color
 * @method static \Database\Factories\LabelFactory factory(...$parameters)
 * @method static Builder|Label whereEnName($value)
 * @method static Builder|Label whereParentId($value)
 * @method static Builder|Label whereShowForClient($value)
 * @method static Builder|Label whereStepDuration($value)
 * @method static Builder|Label whereTextColor($value)
 * @mixin Eloquent
 */
class Label extends Model
{
    use HasFactory;
    protected $table = 'labels';

    public $timestamps = false;

    public $guarded = [];

    public static function columns()
    {
        $columns = ['visa_id','parent_id', 'name', 'en_name','bg_color', 'text_color', 'position','min_step_duration','step_duration','show_for_client'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['auto_text_color','full_name'];

    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
    }

    public function apply()
    {
        return $this->hasMany(Apply::class, 'label_id');
    }

    public function applyLabelDuration()
    {
        return $this->hasMany(ApplyLabelDuration::class,'label_id');
    }

    public function getAutoTextColorAttribute()
    {
        $hex = $this->bg_color;
        $hex = str_replace('#', '', $hex);
        $c_r = hexdec(substr($hex, 0, 2));
        $c_g = hexdec(substr($hex, 2, 2));
        $c_b = hexdec(substr($hex, 4, 2));
        $color = (($c_r * 299) + ($c_g * 587) + ($c_b * 114)) / 1000;
        return $color >= 130 ? "#000000" : "#ffffff";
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
        if (!empty($request->visa_id)) {
            $q->where('visa_id', $request->visa_id);
        }
        return $q;
    }
}
