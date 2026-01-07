<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\BusinessInformation;
use App\Models\BusinessNameInformation;
use App\Models\BusinessStartOperating;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class BusinessStartOperatingFactory extends Factory
{
    protected $model = BusinessStartOperating::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'business_information_id' => BusinessInformation::factory(),
            'business_start_operating' => Carbon::now(),
            'first_sale_date' => Carbon::now(),
            'proposed_starting_date_of_the_first_year' => Carbon::now(),
            'company_name' => $this->faker->lastName(),
            'business_activity' => $this->faker->text(),
            'description' => $this->faker->text(),
        ];
    }
}
