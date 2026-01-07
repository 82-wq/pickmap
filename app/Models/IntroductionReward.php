<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\IntroductionReward
 *
 * @property int $id
 * @property int|null $wallet نقد
 * @property string|null $wallet_unit
 * @property int|null $credit اعتبار / کد تخفیف
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read mixed $title
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward query()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereWallet($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward whereWalletUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|IntroductionReward withoutTrashed()
 * @mixin \Eloquent
 */
class IntroductionReward extends Model
{
    use SoftDeletes;

    protected $table = 'introduction_rewards';

    protected $guarded = [];

    protected $appends = ["title"];

    protected $hidden = [
        'deleted_at',
        'created_at',
        'updated_at',
        'pivot'
    ];


    public static function columns(array $array = [])
    {
        $columns = [
            'wallet',
            'wallet_unit',
            'credit'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }


    public function getTitleAttribute()
    {
        $text = '';
        if ($this->wallet > 0) {
            $text .= money_helper($this->wallet, $this->wallet_unit) . ' ' . __($this->wallet_unit) .' '. __("cash").' ';
        }
        if($this->credit > 0){
            $text .= money_helper($this->credit, "AUD") .' ' . __("AUD") .' '. 'شارژ اعتبار';
        }
        return $text;
    }

}
