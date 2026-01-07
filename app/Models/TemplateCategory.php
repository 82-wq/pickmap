<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\TemplateCategory
 *
 * @property int $id
 * @property string|null $title
 * @property int|null $visa_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Template> $templates
 * @property-read int|null $templates_count
 * @property-read \App\Models\Visa|null $visa
 * @method static \Database\Factories\TemplateCategoryFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategory whereVisaId($value)
 * @mixin \Eloquent
 */
class TemplateCategory extends Model
{

    use HasFactory;
    protected $table = 'template_categories';

    public $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['title','visa_id'];
        if (!empty($array[0]))
            $columns = array_merge($columns, $array);

        return $columns;
    }

    public function templates()
    {
        return $this->hasMany(Template::class, 'category_id')->orderBy('title');
    }

    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }
}
