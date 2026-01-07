<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\VisaDocument
 *
 * @property int $id
 * @property int $visa_id
 * @property string $document_id
 * @property-read \App\Models\Visa|null $visa
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument query()
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VisaDocument whereVisaId($value)
 * @mixin \Eloquent
 */
class VisaDocument extends Model
{
    protected $table = 'visa_document';
    protected $with = ['visa'];
    public static function columns(array $array = [])
    {
        $columns = ['visa_id', 'document_id'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public function visa()
    {
        return $this->belongsTo(Visa::Class,'visa_id');
    }
}
