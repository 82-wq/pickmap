<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\TemplateCategoryVisa
 *
 * @property-read \App\Models\TemplateCategory|null $templateCategories
 * @property-read \App\Models\Visa|null $visa
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategoryVisa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategoryVisa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TemplateCategoryVisa query()
 * @mixin \Eloquent
 */
class TemplateCategoryVisa extends Model
{
    protected $table = 'template_categories_visas';

    public $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = ['visa_id','template_categories_id'];
        if (!empty($array[0]))
            $columns = array_merge($columns, $array);

        return $columns;
    }

    public function templateCategories()
    {
        return $this->belongsTo(TemplateCategory::class, 'template_categories_id');
    }

    public function visa()
    {
        return $this->belongsTo(Visa::class,'visa_id');
    }
}
