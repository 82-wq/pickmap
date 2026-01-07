<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\InstallmentLabels
 *
 * @property int $id
 * @property string|null $title
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels query()
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InstallmentLabels whereTitle($value)
 * @mixin \Eloquent
 */
class InstallmentLabels extends Model
{
    protected $table = 'installments_labels';

    public static function columns(array $array = [])
    {
        $columns = [
            'title',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }
}
