<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\Apply;
use App\Models\City;
use App\Models\Country;
use App\Models\FileNote;
use App\Models\State;
use App\Models\User;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class FileNoteFactory extends Factory
{
    protected $model = FileNote::class;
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
            'creator_id' => User::factory(),
            'visa_id' => Visa::factory(),
            'reservation_id' => NULL,
            'subject' => $this->faker->name(),
            'date_used' => Carbon::now(),
            'description' => $this->faker->text(),
            'amount' => $this->faker->numberBetween(1111,9999),
            'unit' => new Sequence('Minutes', 'Hour', 'Session', 'Service'),
            'department' => new Sequence('financial', 'executive', 'sale'),
        ];
    }
}
