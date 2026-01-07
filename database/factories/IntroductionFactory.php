<?php

namespace Database\Factories;

use App\Models\Apply;
use App\Models\DiscountCode;
use App\Models\Introduction;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;

class IntroductionFactory extends Factory
{
    protected $model = Introduction::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $status = new Sequence('notAccepted', 'commission', 'noAction', 'ProcessingInTheReferralUnit', 'ReferralToSpecializedUnit');

        $paid_status =  new Sequence('pending', 'paid', 'cancelled', 'ReferralToFinanceTeam');
        return [
            'apply_id' => Apply::factory(),
            'user_id' => User::factory(),
            'visa_id' => Visa::factory(),
            'referred_visa_name' => $this->faker->name(),
            'rewarded_visas_id' => NULL,
            'full_name' => $this->faker->firstName() . ' ' . $this->faker->lastName() ,
            'mobile' => $this->faker->phoneNumber(),
            'description' => $this->faker->text(),
            'price' => rand(1111,9999),
            'status' => $status,
            'note' => $this->faker->text(),
            'final_result' => $this->faker->text(),
            'paid_status' =>$paid_status,
            'introduction_reward_id' => NULL,
            'discount_code_id' => ($status == 'paid' && $status == 'commission') ? DiscountCode::factory() : NULL,
        ];
    }
}
