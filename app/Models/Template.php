<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Template
 *
 * @property int $id
 * @property int|null $category_id
 * @property string|null $title
 * @property string|null $template_file
 * @property array|null $tags
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Category|null $category
 * @property-read mixed $template_file_url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkExperience> $workExperiences
 * @property-read int|null $work_experiences_count
 * @method static \Database\Factories\TemplateFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Template newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Template newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Template query()
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereTemplateFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Template whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Template extends Model
{
    use HasFactory;
    protected $table = 'templates';
    protected $casts = ['tags' => 'array'];
    public $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['title', 'tags', 'template_file', 'category_id'];
        if (!empty($array[0]))
            $columns = array_merge($columns, $array);

        return $columns;
    }

    protected $appends = ['template_file_url',];

    public function getTemplateFileUrlAttribute () {
        return $this->template_file ? url($this->template_file) : null;
    }

    public function workExperiences() {
        return $this->belongsToMany(WorkExperience::class,'work_experience_template','template_id', 'work_experience_id');
    }

    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }

    public function templateCategory(){
        return $this->belongsTo(TemplateCategory::class,'category_id');
    }

}
