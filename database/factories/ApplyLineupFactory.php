<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\ApplyGroupConstant;
use App\Constants\ApplyLineupConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplyGroup;
use App\Models\ApplyLineup;
use App\Models\Country;
use App\Models\Group;
use App\Models\Lineup;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Google\Service\Slides\Line;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ApplyLineupFactory extends Factory
{
    protected $model = ApplyLineup::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'apply_id' => Apply::factory(),
            'lineup_id' => Lineup::factory(),
            'user_id' => User::factory(),
            'date' => $this->faker->dateTime(),
            'done_date' => $this->faker->dateTime(),
            'cronjob' => new Sequence(implode(',',ApplyLineupConstant::CronJobs)),
        ];
    }
}
