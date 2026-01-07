<?php

namespace Tests\Feature\Introdaction;

use App\Models\RewardedVisas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class IntrodactionRewardTest extends TestCase
{

    private function setUser()
    {
        return User::find(1);
    }


    public function test_get_rewards_from_visa_id()
    {
        
        $rewardedVisas = RewardedVisas::query()->inRandomOrder()->first();
        $id = $rewardedVisas->id;
        

        $response = $this
        ->actingAs($this->setUser())
        ->get('/api/v3/introduction_reward/'.$id);

        $response->assertStatus(200);
        $response->assertSee('data');
    }

    public function test_get_rewards_from_bad_visa_id()
    {
        $response = $this
        ->actingAs($this->setUser())
        ->get('/api/v3/introduction_reward/6546');

        $response->assertStatus(404);
        $response->assertDontSee('data');
    }  
    
    
    

    
}
