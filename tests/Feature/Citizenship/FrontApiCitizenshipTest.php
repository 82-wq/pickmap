<?php

namespace Tests\Feature\Citizenship;

use App\Constants\CitizenshipConstant;
use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class FrontApiCitizenshipTest extends TestCase
{
    protected static $testClass = null ;

    public function setUp():void
    {
        parent::setUp();
        $this->withoutExceptionHandling();
        $this->launchRequirement();
    }

    public function test_get_citizenship_has_no_data()
    {
        $response = $this->actingAs(static::$testClass->user)->get('/api/v3/citizenship');
        $content = $response->decodeResponseJson();
        $response->assertStatus(200);
        $response->assertSee('data');
        $this->assertIsArray($content['data']);
        $this->assertEmpty($content['data']);
    }

    public function test_insert_citizenship_pr()
    {
        $dataStore = $this->getNeedData();
        list($response, $content) = $this->insertCitizenshipPr($dataStore);

        $response->assertStatus(200);
        $this->assertTrue($content['status'] == "Success");
    }

    public function test_insert_citizenship_pr_assert_failed()
    {
        $this->handleValidationExceptions();

        $dataStore = $this->getNeedData();
        list($response) = $this->insertCitizenshipPr($dataStore);

        // country_id is expected to have validation error
        // (country_id already use in above insert method)
        $response->assertJsonValidationErrors(['country_id']);
        $response->assertStatus(422);
        $response->assertSee('errors');
    }

    public function test_get_citizenship_type_pr()
    {
        $response = $this->actingAs(static::$testClass->user)->get('/api/v3/citizenship?type=pr');
        $content = $response->decodeResponseJson();

        $response->assertStatus(200);
        $response->assertSee('data');
        $this->assertIsArray($content['data']);
        $this->assertNotEmpty($content['data']);
    }

    public function test_insert_citizenship_type_citizenship()
    {
        $dataStore = $this->getNeedData(CitizenshipConstant::TYPE_CITIZENSHIP);
        list($response, $content) = $this->insertCitizenshipPr($dataStore);

        $response->assertStatus(200);
        $this->assertTrue($content['status'] == "Success");
    }

    public function test_insert_citizenship_type_citizenship_assert_failed()
    {
        $this->handleValidationExceptions();

        $dataStore = $this->getNeedData();
        list($response) = $this->insertCitizenshipPr($dataStore);

        // country_id is expected to have validation error
        // (country_id already use in above insert method)
        $response->assertJsonValidationErrors(['country_id']);
        $response->assertStatus(422);
        $response->assertSee('errors');
    }

    public function test_get_citizenship_has_data()
    {
        $response = $this->actingAs(static::$testClass->user)->get('/api/v3/citizenship');
        $content = $response->decodeResponseJson();

        $response->assertStatus(200);
        $response->assertSee('data');
        $this->assertIsArray($content['data']);
        $this->assertNotEmpty($content['data']);
    }

    public function test_delete_all_citizenship_current_user()
    {
        $citizenshipList = static::$testClass->user->citizenship()->get();

        foreach ($citizenshipList as $item)
        {
            $response = $this->actingAs(static::$testClass->user)->delete('/api/v3/citizenship/'.$item->id);
            $response->assertStatus(200);
        }

        static::$testClass->user->delete();
    }

    // REQUIREMENT METHODS

    public function getNeedData($type = null): array
    {
        $startDate = Carbon::now()->format('Y-m-d');
        $endDate = Carbon::now()->addDays()->format('Y-m-d');
        $dataStore = [
            'country_id' => static::$testClass->county_id,
            'type' => $type ?: CitizenshipConstant::TYPE_PERMANENT_RESIDENCY,
            'start_date' => $startDate, 'end_date' => $endDate
        ];
        return $dataStore;
    }

    public function launchRequirement() :void
    {
        $countyIds = Country::query()->inRandomOrder()->first()->id;

        if (! static::$testClass)
        {
            $user = User::create(['email' => 'test@gmail.com', 'password' => bcrypt(123456)]);
            static::$testClass = new self;
            static::$testClass->county_id = $countyIds;
            static::$testClass->user = $user;
        }

    }

    /**
     * @return array
     * @throws \Throwable
     */
    private function insertCitizenshipPr($dataStore): array
    {
        $user = User::first();
        $response = $this->actingAs(static::$testClass->user)->json('POST','/api/v3/citizenship', $dataStore);
        $content = $response->decodeResponseJson();
        return array($response, $content);
    }

}
