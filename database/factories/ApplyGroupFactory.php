<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\ApplyGroupConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplyGroup;
use App\Models\Country;
use App\Models\Group;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ApplyGroupFactory extends Factory
{
    protected $model = ApplyGroup::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'apply_id' => Apply::factory(),
            'group_id' => Group::factory(),
            'status' => new Sequence(implode(',',ApplyGroupConstant::Status)),
            'reject_note' => $this->faker->text(10),
        ];
    }
}
