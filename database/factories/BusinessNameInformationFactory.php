<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\BusinessInformation;
use App\Models\BusinessNameInformation;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class BusinessNameInformationFactory extends Factory
{
    protected $model = BusinessNameInformation::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'business_information_id' => BusinessInformation::factory(),
            'name' => $this->faker->name(),
            'have_registration_name' => rand(0,1),
            'registration_date' => Carbon::now(),
            'company_name' => $this->faker->lastName(),
            'principal_place_of_business' => $this->faker->text(),
            'business_activity' => $this->faker->text(),

        ];
    }
}
