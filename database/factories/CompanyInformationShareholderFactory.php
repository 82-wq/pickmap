<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\BusinessInformation;
use App\Models\BusinessNameInformation;
use App\Models\CompanyInformation;
use App\Models\CompanyInformationShareholder;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class CompanyInformationShareholderFactory extends Factory
{
    protected $model = CompanyInformationShareholder::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'company_information_id' => CompanyInformation::factory(),
            'name' => $this->faker->name(),
            'director' => rand(0,1),
            'spouse' => rand(0,1),
            'third_party' => rand(0,1),
            'number_of_share' => rand(0,50),
        ];
    }
}
