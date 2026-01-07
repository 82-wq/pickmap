<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;


/**
 * App\Models\Form
 *
 * @property int $id
 * @property string|null $type
 * @property string|null $label
 * @property string|null $en_label
 * @property string|null $content
 * @property string|null $en_content
 * @property string|null $en_text_md5
 * @property string|null $en_hash_md5
 * @property mixed|null $options
 * @property mixed|null $form_field
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Error> $errors
 * @property-read int|null $errors_count
 * @property-read mixed $form_field_json
 * @property-read mixed $full_content
 * @property-read mixed $full_label
 * @property-read mixed $options_json
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Structure> $structureAdmin
 * @property-read int|null $structure_admin_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Structure> $structureClients
 * @property-read int|null $structure_clients_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Structure> $structures
 * @property-read int|null $structures_count
 * @method static Builder|Form newModelQuery()
 * @method static Builder|Form newQuery()
 * @method static Builder|Form query()
 * @method static Builder|Form whereContent($value)
 * @method static Builder|Form whereEnContent($value)
 * @method static Builder|Form whereEnHashMd5($value)
 * @method static Builder|Form whereEnLabel($value)
 * @method static Builder|Form whereEnTextMd5($value)
 * @method static Builder|Form whereFormField($value)
 * @method static Builder|Form whereId($value)
 * @method static Builder|Form whereLabel($value)
 * @method static Builder|Form whereOptions($value)
 * @method static Builder|Form whereType($value)
 * @mixin \Eloquent
 */
class Form extends Model
{

    protected $table = 'forms';

    public $timestamps = false;

    protected $guarded = [];

    public static function columns(array $array = [])
    {
        $columns = [
            'type',
            'label',
            'en_label',
            //'description',
            //'en_description',
            'content',
            'en_content',
            //'options',
            //'form_field'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $hidden = ['form_field'];

    protected $appends = ['full_label','full_content','options_json', 'form_field_json'];

    public function getOptionsJsonAttribute()
    {
        $result = [];
        $options = !empty($this->options) ? json_decode($this->options, true) : Null;
//        return $options;
        if (!empty($options[0])) {
            foreach ($options as $option) {
                $result[] = [
                    'key'       => (integer) $option['key'],
                    'full_name' => (auth()->check() && auth()->user()->lang == 'fa') ? $option['fa_name'] : $option['en_name'],
                    'en_name' =>  $option['en_name'],
                    'fa_name' =>  $option['fa_name'],
                ];
            }
        }
        return $result;
    }

    public function getFormFieldJsonAttribute()
    {
        return !empty($this->form_field) ? json_decode($this->form_field, true) : Null;
    }


    public function getFullLabelAttribute()
    {
        return (auth()->check() && auth()->user()->lang == 'fa') ? $this->label : $this->en_label;
    }

    public function getFullContentAttribute()
    {
        return (auth()->check() && auth()->user()->lang == 'fa') ? $this->content : $this->en_content;
    }

    /**
     * @return HasMany
     */
    public function structures()
    {
        return $this->hasMany(Structure::class);
    }

    /**
     * @return HasMany
     */
    public function structureClients()
    {
        return $this->hasMany(Structure::class)->where('for', 'client');
    }

    /**
     * @return HasMany
     */
    public function structureAdmin()
    {
        return $this->hasMany(Structure::class)->where('for', 'admin');
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function errors()
    {
        return $this->belongsToMany(Error::class, 'form_error', 'form_id', 'error_id');
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['label', 'en_label'])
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
