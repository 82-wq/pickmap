<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

class UserWithApplyAndFamilyResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        $user = (new UserResource($this))->toArray($request);

        $isFatherLoaded = $this->relationLoaded('father');
        $isMotherLoaded = $this->relationLoaded('mother');
        $isPartnerLoaded = $this->relationLoaded('partner');
        $isChildrenLoaded = $this->relationLoaded('children');

        $fatherSiblings = new Collection($isFatherLoaded && !empty($this->father) ? $this->father->children : []);
        $motherSiblings = new Collection($isMotherLoaded && !empty($this->mother) ? $this->mother->children : []);
        $siblings = $motherSiblings->merge($fatherSiblings)->whereNotIn('id', $user['id']);


        return array_merge($user, [
            'applies'  => ApplySimpleResource::collection($this->applies),
            'father'   => new UserWithApplyAndFamilyResource($this->when($isFatherLoaded, $this->father)),
            'mother'   => new UserWithApplyAndFamilyResource($this->when($isMotherLoaded, $this->mother)),
            'partner'  => new UserWithApplyAndFamilyResource($this->when($isPartnerLoaded, $this->partner)),
            'siblings' => UserWithApplyAndFamilyResource::collection($this->when($siblings->count(), $siblings)),
            'children' => UserWithApplyAndFamilyResource::collection($this->when($isFatherLoaded && $isMotherLoaded && $isChildrenLoaded, $this->children))
        ]);
    }
}