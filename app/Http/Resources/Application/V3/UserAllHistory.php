<?php

namespace App\Http\Resources\Application\V3;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserAllHistory extends JsonResource
{

    public function with($request)
    {
        return [
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        // $this->getReadableName  This method is taken from any model need to show in History like
        // UserVisaHistory model and UserAssessment model and CitizenshipOrPr model
        $typeText = $this->getReadableName(true);
        $typeName = $this->getReadableName();
        if (app()->getLocale() == 'fa' && $this->country)
        {
            $countryFa = json_decode($this->country->translations);
            $typeText .=  ' '.( ($countryFa->fa) ? $countryFa->fa : $countryFa->name );
        }
        if($this->country_id == 0){
            $typeText = "Schengen visa";
        }
        if($typeName=="assessment"){
            $typeText = "Assessment";
        }


        return [
            'id'               => $this->id,

            // <<
            // these three line of code is for process other model data injected to this collection
            // like App\Models\CitizenshipOrPr , App\Models\UserAssessment ,.. you can add more
            'type_text'        => $typeText,
            'type_name'        => $typeName,
             $typeName         =>  $this->resourceFinder($typeName),
            // >>

            'is_rejected'      => HandleBooleanForResource($this->is_rejected),
            'country'          => $this->country_id == 0
                ? ['id'=>0,'full_name'=>'Shingen visa']
                : new CountryResource($this->country),
            'country_id'       => $this->country_id,
            'state'            => new StateResource($this->state),
            'city'             => new CityResource($this->city),
            'visa_type'        => $this->visa_type,
            'get_at'           => $this->convertDates($this->get_at),
            'enter_country_at' => $this->convertDates($this->enter_country_at),
            'exit_country_at'  => $this->convertDates($this->exit_country_at),
            'families'         => $this->families,
            'travel_reason'    => $this->travel_reason,
            'rejected_at'      => $this->convertDates($this->rejected_at),
            'reject_reason'    => $this->reject_reason,
            'has_assessment'   => HandleBooleanForResource($this->has_assessment),
            'medias'           => UserMediaResource::collection($this->whenLoaded('userMedias'))
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }

    private function resourceFinder(String $typeName)
    {
        $resourceLookup = [
            'pr'            => CitizenshipOrPrResource::class,
            'citizenship'   => CitizenshipOrPrResource::class,
            'assessment'    => UserAssessmentResource::class,
            'visa'          => UserVisaHistoryResource::class,
            'TripsHistory'  => UserTripsHistoryResource::class,
        ];

        return isset($resourceLookup[$typeName])
            ? new $resourceLookup[$typeName]($this->resource)
            : null;
    }
}
