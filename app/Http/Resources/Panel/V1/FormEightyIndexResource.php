<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\CitizenshipConstant;
use App\Constants\CountryConstant;
use App\Constants\UserChangeConstant;
use App\Http\Resources\Application\V3\AddressCollection;
use App\Http\Resources\Application\V3\AustralianFamilyResource;
use App\Http\Resources\Application\V3\CitizenshipOrPrResource;
use App\Http\Resources\Application\V3\EducationResource;
use App\Http\Resources\Application\V3\UserVisaHistoryResource;
use App\Http\Resources\Application\V3\WorkExperienceResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class FormEightyIndexResource extends JsonResource
{
    public $user;
    public $userChangedName;
    public $userChangedBrithDay;
    public $addresses;
    public $address;
    public $citizenship;
    public $citizenshipCurrent;
    public $permanentResidency;
    public $visaHistories;

    public function __construct($resource)
    {
        parent::__construct($resource);
        $this->userChangedName = $this->userChanges->whereBetween('type', [UserChangeConstant::FIRST_NAME, UserChangeConstant::LAST_NAME]);
        $this->userChangedBrithDay = $this->userChanges->whereBetween('type', [UserChangeConstant::BIRTH_DATE]);
        $this->addresses = $this->addresses()->with(['state', 'city', 'country'])->latest('to_date')->get();
        $this->address = $this->addresses->first();
        $this->citizenship = $this->whenLoaded('citizenship')->where('type', CitizenshipConstant::TYPE_CITIZENSHIP);
        $this->permanentResidency = $this->whenLoaded('citizenship')->where('type', CitizenshipConstant::TYPE_PERMANENT_RESIDENCY);
        $this->citizenshipCurrent = $this->citizenship()->whereDate('end_date', '>=', now())->first();

        $this->visaHistories = $this->visaHistories()
            ->where("country_id", '!=', CountryConstant::AUSTRALIA_COUNTRY_ID)
            ->get()
            ->sortByDesc('exit_country_at');
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return array_merge(
            $this->partA(),
            $this->partB(),
            $this->partC(),
            $this->partD(),
            $this->partF(),
            $this->partH(),
            $this->partQ()
        );
    }

    public function partA()
    {
//        $other_names_list = $this->userChangedName->map(function ($userChangedName) {
//            return collect($userChangedName->toArray())
//                ->only(['type', 'description','old','new','change_at'])
//                ->all();
//        });


        $all_given_names = ($last = $this->userChangedName->where('type', 'first_name')->pluck('new')->toArray()) ? $last : [];


        return [
            "a" =>
            [
                // .1
                'section_title' => 'Part A – Applicant details',
                'first_name' => $this->en_first_name,
                'last_name' => $this->en_last_name,
                'sex' => $this->gender, // male / female
                'date_of_birth' => $this->show_birth_date,
                "current_address" => [
                    'city_of_birth' => $this->address ? $this->address->city->name : null, //شهر/شهر محل تولد
                    'state_of_birth' => $this->address ? $this->address->state->name : null, //ایالت/استان/منطقه
                    'country_of_birth' => $this->address ? $this->address->country->name : null,
                ],
                // .4
                'other_names' => (bool)$this->userChangedName->count(), // true / false ???
                // اسامی گذفشته که به انگلیسی تغییر کرده رو به انگلیسی میخواد اما تعیین نشده جایی
                'other_names_list' => $this->userChangedName->toArray(), // if other_names is true
                // .5
                'have_different_date_of_birth' => (bool)$this->userChangedBrithDay->count(),
                'different_date_of_birth_list' => $this->userChangedBrithDay->toArray(),
                'old_date_of_birth' => ($birthDate = $this->userChangedBrithDay->first()) ? $birthDate->old : '', // ****** old
                // .7
                "hold_or_have_other_citizenship" => $this->citizenship->count() > 0,
                "other_citizenship_detail" => CitizenshipOrPrResource::collection($this->citizenship),
                // .8
                "currently_have_permanent_residency" => $this->permanentResidency->isNotEmpty(), // true/false
                'list_all_other_countries_permanent_residency' => CitizenshipOrPrResource::collection($this->permanentResidency),  // if q8_currently_have_pr is true
            ]
            ];
    }

    public function partB()
    {
        return [
            "b" =>
            [
                'title' => 'Part B – Passport details',
                "have_current_passport" => (bool)$this->passport_number, // true/false
                "current_passport_number" => $this->passport_number,
                "current_date_of_expiry" => $this->show_passport_expired_at,
                "nationality" => $this->country ? explode(' ', $this->country->currency_name)[0] : null,
                /* Have you ever had any previous passports or travel documents
                *  (including expired, lost or stolen documents)?*/
                "have_a_previous_passport" => (bool)$this->old_passport_is_active,
                // .12
                // .13 dont have
                "old_passport_number" => $this->old_passport_number,
                "old_passport_date_of_issue" => $this->old_passport_created_at,
                "old_passport_date_of_expiry" => $this->old_passport_expired_at,
                "first_name_per_passport" => '--',
                "last_name_per_passport" => '--',
                "old_passport_country" => '--',
            ]

        ];
    }

    public function partC()
    {
        return [
            "c" =>
            [
                'title' => 'Part C – Identity documents',
                //Do you currently have, or have you ever had, any national identity
                //documents or numbers (including birth registration numbers, social
                //security cards etc)?
                // .14
                "have_or_had_national_identity_documents_or_numbers" => (bool)$this->national_code,
                "type_of_identification_document" => 'national Code',
                "country_of_issue" => $this->country ? $this->country->name : null,
                "identification_number_shown" => $this->national_code

            ]
        ];
    }

    public function partD()
    {
        return [
            "d" =>
            [
                'Part D – Address and contact details' => 'Part D – Address and contact details',
                // .15
                "email_address" => ($this->email_two ? $this->email_two.' , ' : '') . $this->email,
                // .16
                "mobile" => ($this->mobile_two ? $this->mobile_two.' , ' : '') . $this->mobile,
                // .17
                // Your address history for the last 10 years
                "address_history" =>  (new AddressCollection($this->addresses))->resource,
            ]
        ];
    }

    public function partE()
    {
        return [
            "Part E – International travel / movements" =>
            [
                /*****
                 * Part E – International travel / movements
                 * نداریم
                 */
                //Have you travelled to any country other than Australia in the last 10 years?
                // .18
                "Have you travelled to any country" => (bool)$this->visaHistories->count(),
                "Details in chronological" => UserVisaHistoryResource::collection($this->visaHistories),
            ]
        ];
    }

    public function partF()
    {
        return [
            "f" =>
            [
                /*****
                 * Part F – Employment
                 */
                // .19
                'title' => 'Part F – Employment',
                "details_of_all_employment" => WorkExperienceResource::collection($this->workExperiencesScenario),
            ]
        ];
    }

    public function partG()
    {
        return [
            "Part G – Education" =>
                [
                    /*****
                     * Part G – Education
                     */
                    // completed /withdrew /Currently enrolled   نداریم
                    // .20
                    "Details of all tertiary education" => EducationResource::collection($this->educations),
                ]
            ];
    }

    public function partH()
    {
        $isCurrentlyInAustralia = false;
        $australiaAddresses = [];
        $now = now();
        foreach ($this->addresses as $address)
        {
            if ($address->country->name == "Australia")
            {
                if($address->to_date >= $now){
                    $isCurrentlyInAustralia = true;
                }
                $australiaAddresses[] = $address;
            }
        }
        return [
            "h"=>
            [
                /*****
                 * Part H – Proposed travel or further stay details
                 */
                "title" => 'Part H – Proposed travel or further stay details',
                "is_currently_in_australia" => $isCurrentlyInAustralia,
                "australia_addresses" => $australiaAddresses ? $australiaAddresses : null
            ]
        ];
    }

    public function partQ()
    {
        return [
            "q" =>
            [
                /**
                 * Part Q – Associated people
                 */

                // جواب سوال های 47 و 48
                // Do you have any personal contacts in Australia?
                // .47
                'title' => 'Part Q – Associated people',
                "have_personal_contacts_in_australia" => (bool)$this->australianFamilies->count(),
                "personal_contacts" => AustralianFamilyResource::collection($this->australianFamilies),
                "family_members" => $this->dependents,
            ]
        ];
    }
}
