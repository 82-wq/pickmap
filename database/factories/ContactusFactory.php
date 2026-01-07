<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\Contactus;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ContactusFactory extends Factory
{
    protected $model = Contactus::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'apply_id' => Apply::factory(),
            'visa_id' => Visa::factory(),
            'expert_id' => User::factory(),
            'contact_with' => new Sequence('lawyer', 'consultant', 'finance'),
            'context' => $this->faker->text(191),
            'contact_result' => $this->faker->text(191),
            'message' => $this->faker->text(191),
            'status' => new Sequence('New', 'Answered'),
        ];
    }
}
