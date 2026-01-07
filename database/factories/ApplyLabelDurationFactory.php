<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplyLabelDuration;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ApplyLabelDurationFactory extends Factory
{
    protected $model = ApplyLabelDuration::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $rand_end_date = rand(1,9);
        return [
            'operator_id' => User::factory(),
            'label_id' => Apply::factory(),
            'apply_id' => Visa::factory(),
            'step_duration_by_apply' => Country::factory(),
            'end_date' => Carbon::now(),
            'extends_date' => $rand_end_date,
            'final_end_date' => Carbon::now()->addDays($rand_end_date),
            'who_request_extra_date' => new Sequence('Operator','Client'),
            'reason' => $this->faker->text(10),
            'description' => $this->faker->text(10),
            'exit_date' => NULL,
            'is_active' => 1,

        ];
    }
}
