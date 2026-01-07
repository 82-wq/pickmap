<?php

namespace App\Models;


/**
 * App\Models\UserMediaArchive
 *
 * @property int $id
 * @property int $document_id
 * @property string $mediaable_type
 * @property int $mediaable_id
 * @property int|null $apply_id
 * @property string $file
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \App\Models\Document|null $document
 * @property-read mixed $file_url
 * @property-read Model|\Eloquent $mediaable
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereMediaableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereMediaableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMediaArchive whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class UserMediaArchive extends Model
{

    protected $table = 'user_medias_archive';

    public static function columns(array $array = [])
    {
        $columns = [
            'document_id',
            'mediaable_id',
            'mediaable_type',
            'apply_id',
            'file',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'file_url'
    ];

    protected function asJson($value)
    {
        return json_encode($value,JSON_UNESCAPED_UNICODE);
    }

    public function getFileUrlAttribute()
    {
        return !empty($this->file) ? url('/') . '/' . $this->file . '?_t='.date('YmdGis').time().rand(1111,9999) : null;
    }


    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    public function mediaable()
    {
        return $this->morphTo();
    }

    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }


}
