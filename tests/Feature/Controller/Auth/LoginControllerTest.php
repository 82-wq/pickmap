<?php

namespace Tests\Feature\Controller\Auth;

use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_login()
    {
        // Create a test user using the factory
        VerificationCode::factory();
        $user = User::factory()->create(['password' => bcrypt('password')]);
        VerificationCode::query()->insert(['user_id'=>$user->id, 'code'=>111111, 'expired_at'=>Carbon::now()->addMinutes(2)]);
        // Attempt to login with the user credentials
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'sms_verification_code' => 111111,
        ]);
        $response->assertStatus(302);
    }

}
