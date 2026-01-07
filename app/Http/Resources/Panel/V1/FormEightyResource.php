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

class FormEightyResource extends JsonResource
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
        $details_in_English = $this->userChangedName->map(function ($userChangedName) {
            return collect($userChangedName->toArray())
                ->only(['type', 'description','old','new','change_at'])
                ->all();
        });

        $all_given_names = ($last = $this->userChangedName->where('type', 'first_name')->pluck('new')->toArray()) ? $last : [];

       
        return [
            "Part A – Applicant details" => 
            [
                // .1
                'First name' => $this->en_first_name,
                'Last name' => $this->en_last_name,
                'Sex' => $this->gender, // male / female
                'Date of birth' => $this->show_birth_date,
                "Current address" => [
                    [
                        'Town/City of birth' => $this->address ? $this->address->city->name : null, //شهر/شهر محل تولد
                        'State/Province/Region' => $this->address ? $this->address->state->name : null, //ایالت/استان/منطقه
                        'Country' => $this->address ? $this->address->country->name : null,
                    ]
                ],
                // .4
                'Other names' => (bool)$this->userChangedName->count(), // true / false ???
                // اسامی گذفشته که به انگلیسی تغییر کرده رو به انگلیسی میخواد اما تعیین نشده جایی
                'Details in English' => $details_in_English, // if other_names is true
                // .5
                'Have different date of birth' => (bool)$this->userChangedBrithDay->count(),
                'Old  date of birth' => ($birthDate = $this->userChangedBrithDay->first()) ? $birthDate->old : '', // ****** old
                // .7
                "Hold or have other citizenship" => $this->citizenship->count() > 0,
                "Other citizenship detail" => CitizenshipOrPrResource::collection($this->citizenship),
                // .8
                "Currently have permanent residency" => $this->permanentResidency->isNotEmpty(), // true/false
                'List all other countries (permanent residency)' => CitizenshipOrPrResource::collection($this->permanentResidency),  // if q8_currently_have_pr is true
            ]
            ];
    }

    public function partB()
    {
        return [
            "Part B – Passport details" =>
            [
                "Have current passport" => (bool)$this->passport_number, // true/false
                "Current passport number" => $this->passport_number,
                "Current date of expiry" => $this->show_passport_expired_at,
                "Nationality" => $this->country ? explode(' ', $this->country->currency_name)[0] : null,
                /* Have you ever had any previous passports or travel documents
                *  (including expired, lost or stolen documents)?*/
                "Have a previous passport" => (bool)$this->old_passport_is_active,
                // .12
                // .13 dont have
                "Expire/Old passport number" => $this->old_passport_number,
                "Expire/Old passport date of issue" => $this->old_passport_created_at,
                "Expire/Old passport date of expiry" => $this->old_passport_expired_at,
            ]

        ];
    }

    public function partC()
    {
        return [
            "Part C – Identity documents" => 
            [
                //Do you currently have, or have you ever had, any national identity
                //documents or numbers (including birth registration numbers, social
                //security cards etc)?
                // .14
                "Have or had national identity documents or numbers" => (bool)$this->national_code,
                "Details" => [
                    [
                        "Type of identification document" => 'national Code',
                        "Country of issue" => $this->country ? $this->country->name : null,
                        "Identification number shown" => $this->national_code
                    ]
                ],
            ]
        ];
    }

    public function partD()
    {
        return [
            "Part D – Address and contact details" => 
            [
                // .15
                "Email address" => ($this->email_two ? $this->email_two.' , ' : '') . $this->email,
                // .16
                "Mobile" => ($this->mobile_two ? $this->mobile_two.' , ' : '') . $this->mobile,

                // .17
                // Your address history for the last 10 years
                "Address history for the last 10 years" =>  (new AddressCollection($this->addresses))->resource,]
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
            "Part F – Employment" => 
            [
                /*****
                 * Part F – Employment
                 */
                // .19
                "Details of all employment" => WorkExperienceResource::collection($this->workExperiencesScenario),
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
            if ($address->country->name == "Australia" && $address->to_date >= $now) 
            {
                $isCurrentlyInAustralia = true;
                $australiaAddress[] = $address;
            }
        }
        return [
            "Part H – Proposed travel or further stay details"=>
            [
                /*****
                 * Part H – Proposed travel or further stay details
                 */
                "Is currently in Australia" => $isCurrentlyInAustralia,
                "Australia addresses" => $australiaAddresses ? $australiaAddresses : "Nothing"
            ]
        ];
    }

    public function partQ()
    {
        return [
            "Part Q – Associated people" =>
            [
                /**
                 * Part Q – Associated people
                 */

                // جواب سوال های 47 و 48
                // Do you have any personal contacts in Australia?
                // .47
                "Have personal contacts in australia" => (bool)$this->australianFamilies->count(),
                "Personal contacts" => AustralianFamilyResource::collection($this->australianFamilies)
            ]
        ];
    }
}
