<?php

namespace Database\Factories;

use App\Models\Error;
use App\Models\Event;
use App\Models\Label;
use App\Models\User;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $is_for_visa = rand(0,1);
        return [
            'user_id_created' => User::factory(),
            'visa_id' => Visa::factory(),
            'label_id' => $is_for_visa == 0 ? Label::factory() : null,
            'is_for_visa' => $is_for_visa,
            'is_active' => rand(0,1),
            'name' =>$this->faker->name(),
            'description' => $this->faker->text(),
            'start_date' => Carbon::now(),
            'start_date_jalali' => ConvertDateMiladiToJalali(Carbon::now()->format('Y/m/d')),
            'end_date' => Carbon::now(),
            'end_date_jalali' => ConvertDateMiladiToJalali(Carbon::now()->format('Y/m/d')),
            'day' => $this->faker->text(10),
            'start_time_ir' => Carbon::now()->format('h:m:i'),
            'end_time_ir' => Carbon::now()->addMinutes(120)->format('h:m:i'),
            'start_time_aud' => Carbon::now()->format('h:m:i'),
            'end_time_aud' => Carbon::now()->addMinutes(120)->format('h:m:i'),
            'link' => $this->faker->url(),
        ];
    }
}
