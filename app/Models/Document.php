<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Document
 * This is the model class for table "documents"
 *
 * @property int                        $id
 * @property string|null                $name
 * @property string|null                $en_name
 * @property string                     $type
 * @property string|null                $mimes
 * @property int|null                   $max_size
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Media|null            $media
 * @property-read Collection|Media[]    $medias
 * @property-read int|null              $medias_count
 * @property-read string|null           $full_name
 * @method static Builder|Document newModelQuery()
 * @method static Builder|Document newQuery()
 * @method static Builder|Document query()
 * @method static Builder|Document whereEnName($value)
 * @method static Builder|Document whereId($value)
 * @method static Builder|Document whereMaxSize($value)
 * @method static Builder|Document whereMimes($value)
 * @method static Builder|Document whereName($value)
 * @method static Builder|Document whereType($value)
 * @property int|null $category_id
 * @property int|null $need_confirm_by_user
 * @property int|null $is_for_user
 * @property int|null $new_document_id
 * @property string|null $description
 * @property-read \App\Models\Category|null $category
 * @property-read string $doc_full_name
 * @property-read Collection<int, \App\Models\UserMedia> $user_medias
 * @property-read int|null $user_medias_count
 * @property-read Collection<int, \App\Models\Visa> $visaDocument
 * @property-read int|null $visa_document_count
 * @property-read Collection<int, \App\Models\Visa> $visas
 * @property-read int|null $visas_count
 * @method static \Database\Factories\DocumentFactory factory(...$parameters)
 * @method static Builder|Document whereCategoryId($value)
 * @method static Builder|Document whereDescription($value)
 * @method static Builder|Document whereIsForUser($value)
 * @method static Builder|Document whereNeedConfirmByUser($value)
 * @method static Builder|Document whereNewDocumentId($value)
 * @mixin Eloquent
 */
class Document extends Model
{
    use HasFactory;
    protected $table = 'documents';

    public $timestamps = false;

    protected $guarded = [];

    public $appends = ['full_name','doc_full_name'];


    public static function columns()
    {
        $columns = ['category_id','name', 'en_name', 'type', 'mimes', 'max_size', 'description', 'need_confirm_by_user', 'need_confirm_by_user'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    /**
     * @return string
     */
    public function getFullNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa') {
            $fullName = $this->name;
        }else{
            $fullName = $this->en_name;
        }
        return $fullName;
    }

    /**
     * @return string
     */
    public function getDocFullNameAttribute()
    {
        if (auth()->check() && auth()->user()->lang == 'fa') {
            $fullName = $this->name;
        }else{
            $fullName = $this->en_name;
        }
        return $fullName;
    }

    /**
     * @return BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany
     */
    public function medias()
    {
        return $this->hasMany(Media::class);
    }

    /**
     * @return HasOne
     */
    public function media()
    {
        return $this->hasOne(Media::class);
    }

    /**
     * @return BelongsToMany
     */
    public function visas()
    {
        return $this->belongsToMany(Visa::class,'visa_document','document_id','visa_id');
    }

    /**
     * @return BelongsToMany
     */
    public function visaDocument()
    {
        return $this->belongsToMany(Visa::class,'visa_document' ,'document_id','visa_id');
    }


    /**
     * @return HasMany
     */
    public function user_medias()
    {
        return $this->hasMany(UserMedia::class);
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
        if (!empty($request->category_id)) {
            $q->where('category_id', $request->category_id);
        }
        if (!empty($request->status)) {
            $q->where('status', $request->status);
        }
        return $q;
    }
}
