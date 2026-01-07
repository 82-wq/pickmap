<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\BusinessInformation;
use App\Models\BusinessNameInformation;
use App\Models\CompanyInformation;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class CompanyInformationFactory extends Factory
{
    protected $model = CompanyInformation::class;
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
            'abn' => $this->faker->text(25),
            'registration_date' => Carbon::now(),
            'number_of_shares' => rand(0,50),
            'business_activity' => $this->faker->text(),

        ];
    }
}
