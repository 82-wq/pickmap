<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Visa
 * This is the model class for table "visas"
 *
 * @property int                        $id
 * @property string|null                $type
 * @property string|null                $short_name
 * @property string                     $name
 * @property string                     $image
 * @property string|null                $description
 * @property string                     $status
 * @property int                        $is_show_text
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 * @property string|null                $deleted_at
 * @property-read Collection|Item[]     $accountingSteps
 * @property-read int|null              $accounting_steps_count
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Collection|Item[]     $executiveSteps
 * @property-read int|null              $executive_steps_count
 * @property-read string                $full_en_name
 * @property-read string                $full_name
 * @property-read string                $just_name
 * @property-read string|null        $image_path
 * @property-read string|null        $image_url
 * @property-read string|null        $show_created_at
 * @property-read string|null        $show_updated_at
 * @property-read Collection|Item[]  $items
 * @property-read int|null           $items_count
 * @property-read Collection|Label[] $labels
 * @property-read int|null           $labels_count
 * @property-read Collection|Step[]  $officerStep
 * @property-read int|null           $officer_step_count
 * @property mixed                   en_name
 * @method static Builder|Visa newModelQuery()
 * @method static Builder|Visa newQuery()
 * @method static Builder|Visa query()
 * @method static Builder|Visa whereCreatedAt($value)
 * @method static Builder|Visa whereDeletedAt($value)
 * @method static Builder|Visa whereDescription($value)
 * @method static Builder|Visa whereId($value)
 * @method static Builder|Visa whereImage($value)
 * @method static Builder|Visa whereIsShowText($value)
 * @method static Builder|Visa whereName($value)
 * @method static Builder|Visa whereShortName($value)
 * @method static Builder|Visa whereStatus($value)
 * @method static Builder|Visa whereType($value)
 * @method static Builder|Visa whereUpdatedAt($value)
 * @property-read Collection<int, \App\Models\Apply> $applies
 * @property-read int|null $applies_count
 * @property-read Collection<int, \App\Models\BusinessInformation> $businessInformation
 * @property-read int|null $business_information_count
 * @property-read Collection<int, \App\Models\Category> $categories
 * @property-read int|null $categories_count
 * @property-read Collection<int, \App\Models\Category> $category
 * @property-read int|null $category_count
 * @property-read Collection<int, \App\Models\ContractPackage> $contractPackage
 * @property-read int|null $contract_package_count
 * @property-read Collection<int, \App\Models\Document> $documents
 * @property-read int|null $documents_count
 * @property-read Collection<int, \App\Models\Group> $group
 * @property-read int|null $group_count
 * @property-read Collection<int, \App\Models\Lineup> $lineups
 * @property-read int|null $lineups_count
 * @property-read Collection<int, \App\Models\TemplateCategory> $templateCategories
 * @property-read int|null $template_categories_count
 * @method static \Database\Factories\VisaFactory factory(...$parameters)
 * @method static Builder|Visa whereEnName($value)
 * @mixin Eloquent
 */
class Visa extends Model
{
    use HasFactory;
    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['name', 'en_name','short_name', 'type', 'image', 'description', 'status','category_type','subclass'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['full_name','just_name', 'image_path', 'image_url', 'full_en_name', 'show_created_at', 'show_updated_at'];


    /**
     * @return MorphMany
     */
    public function items()
    {
        return $this->morphMany(Item::class, 'itemable');
    }

    /**
     * @return MorphMany
     */
    public function executiveSteps()
    {
        return $this->morphMany(Item::class, 'itemable')->where('for', 'ExecutiveSteps')->orderBy('position', 'ASC');
    }

    /**
     * @return MorphMany
     */
    public function accountingSteps()
    {
        return $this->morphMany(Item::class, 'itemable')->where('for', 'AccountingSteps')->orderBy('position', 'ASC');
    }

    /**
     * @return HasMany
     */
    public function officerStep()
    {
        return $this->hasMany(Step::class)->orderBy('position', 'ASC');
    }

    /**
     * @return HasMany
     */
    public function applies()
    {
        return $this->hasMany(Apply::class,'visa_id');
    }

    public function businessInformation()
    {
        return $this->hasMany(BusinessInformation::class, 'visa_id');
    }


    /**
     * @return HasMany
     */
    public function labels()
    {
        return $this->hasMany(Label::class)->orderBy('position', 'ASC');
    }

    /**
     * @return BelongsToMany
     */
    public function lineups()
    {
        return $this->belongsToMany(Lineup::class,'visa_lineup','visa_id','lineup_id');
    }

    /**
     * @return BelongsToMany
     */
    public function group()
    {
        return $this->belongsToMany(Group::class,'visa_group','visa_id','group_id');
    }

    /**
     * @return BelongsToMany
     */
    public function documents()
    {
        return $this->belongsToMany(Document::class,'visa_document','visa_id','document_id');
    }


    /**
     * @return BelongsToMany
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class,'visa_category','visa_id','category_id');
    }

    /**
     * @return BelongsToMany
     */
    public function category()
    {
        return $this->belongsToMany(Category::class,'visa_category','visa_id','category_id');
    }

    /**
     * @return BelongsToMany
     */
    public function contractPackage()
    {
        return $this->hasMany(ContractPackage::class,'visa_id');
    }

    /**
     * @return string|null
     */
    public function getImagePathAttribute()
    {
        return !empty($this->image) ? '/' . $this->image : null;
    }

    /**
     * @return string|null
     */
    public function getImageUrlAttribute()
    {
        return !empty($this->image) ? url('/') . '/' . $this->image : null;
    }

    /**
     * @return string
     */
    public function getJustNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa') {
            $name = $this->name?:'';
        }  else {
            $name = $this->en_name?:'';
        }
        return $name;
    }

    /**
     * @return string
     */
    public function getFullNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa') {
            $fullName = $this->name . ' ' . $this->type;
        }
        else {
            $fullName = $this->en_name . ' ' . $this->type;
        }
        return $fullName;
    }

    /**
     * @return string
     */
    public function getFullEnNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa') {
            $fullName = $this->name . ' <br> ' . $this->type;
        }
        else {
            $fullName = $this->en_name . ' <br> ' . $this->type;
        }
        return $fullName;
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

    public function templateCategories()
    {
        return $this->hasMany(TemplateCategory::class);
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['name', 'short_name', 'type', 'description'])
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
