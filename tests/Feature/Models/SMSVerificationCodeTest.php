<?php

namespace Tests\Feature\Models;

use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\Model;
use App\Models\VerificationCode;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SMSVerificationCodeTest extends TestCase
{
    use RefreshDatabase;
    protected $table = 'sms_verification_codes';
    protected $model = VerificationCode::class;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_insert_data()
    {
        $old_count = $this->model::count();
        $this->model::factory()->create();
        $this->assertDatabaseCount($this->table,$old_count+1);
    }
    public function test_get_data()
    {
        if($this->model::count() == 0){
            $this->model::factory()->create();
        }
        $data = $this->model::firstOrFail();
        $this->assertJson($data);
    }

    public function test_update_data()
    {
        $this->model::factory()->create();
        $data = $this->model::orderBy('id', 'DESC')->limit(1)->latest();
        $data->update(['code' => 100001]);
        $this->assertDatabaseHas($this->table, ['code' => 100001]);
    }

    public function test_delete_data()
    {
        $count = $this->model::count();
        if($count > 0){
            $this->model::orderBy('id','DESC')->limit(1)->delete();
            $count = $count - 1;
        }
        $this->assertDatabaseCount($this->table,$count);
    }

    public function test_relationship_with_user()
    {
        $state = $this->model::factory()->for(User::factory())->create();
        $this->assertTrue(isset($state->user->id));
        $this->assertTrue($state->user instanceof User);
    }


}
