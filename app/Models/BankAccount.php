<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\BankAccount
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $account_owner
 * @property string|null $account_number
 * @property string|null $sheba_number
 * @property string|null $cart_number
 * @property int|null $is_active
 * @property int|null $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstallmentDepositToBank> $installmentDepositToBank
 * @property-read int|null $installment_deposit_to_bank_count
 * @method static \Database\Factories\BankAccountFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount query()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereAccountNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereAccountOwner($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereCartNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereShebaNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class BankAccount extends Model
{
    use HasFactory;
    protected $table = 'bank_accounts';
    protected $guarded = [];
    public static function columns(array $array = [])
    {
        $columns = [
            'name',
            'account_owner',
            'account_number',
            'sheba_number',
            'cart_number',
            'is_active',
            'sort',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    /**
     * @return HasMany
     */
    public function installmentDepositToBank()
    {
        return $this->hasMany(InstallmentDepositToBank::class);
    }

}
