<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class AdmissionFactory extends Factory
{
    protected $model = Admission::class;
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
            'country_id' => Country::factory(),
            'campus_id' => NULL,
            'officer_id' => User::factory(),
            'date_receipt_coe' => Carbon::now(),
            'date_sent_to_agent' => Carbon::now(),
            'start_term_year' => $this->faker->numberBetween(2022,2030),
            'start_term' => $this->faker->text(10),
            'institute' => NULL,
            'course' => $this->faker->text(100),
            'application_registration_date' => Carbon::now(),
            'date_of_receiving_the_result' => Carbon::now(),
            'description' => $this->faker->text(100),
            'offer_status' => new Sequence(implode(',',AdmissionConstant::Affer_Status)),
            'type' => new Sequence(implode(',',AdmissionConstant::AdmissionTypes)),
            'sub_agent' => 'VisaPick',
            'agent' => 'VisaPick',
            'contact' => $this->faker->text(),
            'date_of_meeting_final_course' => Carbon::now(),
            'date_of_visa_lodgement' => Carbon::now(),
            'date_of_visa_grant' => Carbon::now(),
            'priority' => rand(1,9),
            'date_of_submission_of_gte_documents' => Carbon::now(),
            'commission_status' => new Sequence(implode(',',AdmissionConstant::commission_status)),
            'followup_status' => new Sequence(implode(',',AdmissionConstant::followup_status)),
            'end_date' => Carbon::now(),
            'description_receiving_commission' => $this->faker->text(),
        ];
    }
}
