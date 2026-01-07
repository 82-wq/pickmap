<?php


namespace App\Http\Controllers\Pkg;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

class VisapickHashController extends Controller
{

    private static $secretKey;

    public function __construct()
    {
        self::$secretKey = config('visapick-hash.VISAPICK_HASH_SECRET_KEY');
    }

    public static function generateAuthHash($userId)
    {
        $user = User::find($userId);
        // Ensure user is found
        if (!$user) {
            throw new \Exception('User not found.');
        }
        $combinedString = (!empty($user->email) ? $user->email : '') .  (!empty($user->mobile) ? $user->mobile : '') . time() . rand(11111,99999);
        return hash_hmac('sha512', $combinedString, self::$secretKey);
    }

}
