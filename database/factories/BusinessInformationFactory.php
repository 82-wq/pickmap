<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\BusinessInformation;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class BusinessInformationFactory extends Factory
{
    protected $model = BusinessInformation::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'apply_id' => Apply::factory(),
            'user_id' => User::factory(),
            'visa_id' => Visa::factory(),
            'invitation_date_188' => Carbon::now(),
            'first_arrival_to_state' => Carbon::now(),
            'date_of_grant' => Carbon::now(),
            'nominated_by' => 0,
            'state_requirements_link' => $this->faker->imageUrl(),
        ];
    }
}
