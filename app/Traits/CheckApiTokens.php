<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\NewAccessToken;

/**
 * Trait FilterableTrait
 *
 * @package App\Traits
 *
 * @method static Builder filter(array $filters)
 */
trait CheckApiTokens
{
	use HasApiTokens;

    public function createToken(string $name, array $abilities = ['*'])
    {
        $token = $this->tokens()->create([
            'name' => $name,
            'last_used_ip' => config('sanctum.get_ip_user') ? request()->ip() : '4',
            'token' => hash('sha256', $plainTextToken = Str::random(config('sanctum.api_token_character'))),
            'abilities' => $abilities,
        ]);

        return new NewAccessToken($token, $token->getKey().'|'.$plainTextToken);
    }

}