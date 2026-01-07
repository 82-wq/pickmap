<?php

namespace Database\Factories;

use App\Constants\LanguageCertificateConstant;
use App\Models\Country;
use App\Models\LanguageCertificate;
use App\Models\VerificationCode;
use App\Models\State;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;

class LanguageCertificateFactory extends Factory
{

    protected $model = LanguageCertificate::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'type' => LanguageCertificateConstant::CERTIFICATES[rand(0,9)],
            'exam_reference_number' => $this->faker->numberBetween(11111111,999999999999),
            'overall' => rand(1,99),
            'reading' => rand(1,99),
            'writing' => rand(1,99),
            'listening' => rand(1,99),
            'speaking' => rand(1,99),
            'status' => new Sequence('pending', 'accepted', 'rejected'),
            'reject_note' => $this->faker->text(),
            'get_certificate_at' => Carbon::now(),
            'certificate_expired_at' => Carbon::now()->addYear(),
        ];
    }
}
