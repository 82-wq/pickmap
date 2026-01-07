<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\RepeatUserAlert
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $email
 * @property string|null $token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $expired_at
 */
class PasswordReset extends Model
{
    protected $table = 'password_resets';
    protected $guarded = [];

    public static function columns(array $array = []):array
    {
        $columns = ['user_id','email', 'token', 'expired_at'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

}
