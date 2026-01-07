<?php

namespace App\Http\Resources\Application\V3;

use App\Traits\UserModelHelpers;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

class UserWithApplyAndFamilyResource extends JsonResource
{

    use UserModelHelpers;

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


        $familyBadgeCount = 0;

        if ($isFatherLoaded && $isMotherLoaded && $isChildrenLoaded) {
            $familyCount = $siblings->count();
            $familyCount += $this->children->count();

            $familyBadgeCount += $this->calculateUserBadges([$this]);
            $familyBadgeCount += $this->calculateUserBadges($siblings);
            $familyBadgeCount += $this->calculateUserBadges($this->children);

            if (!empty($this->father)) {
                $familyCount++;
                $familyBadgeCount += $this->calculateUserBadges([$this->father]);
            }
            if (!empty($this->mother)) {
                $familyCount++;
                $familyBadgeCount += $this->calculateUserBadges([$this->mother]);
            }
            if (!empty($this->partner)) {
                $familyCount++;
                $familyBadgeCount += $this->calculateUserBadges([$this->partner]);
            }

            $user = array_merge($user, ['family_count' => $familyCount, 'family_badge_count' => $familyBadgeCount]);
        }


        return array_merge($user, [
            'father'   => new UserWithApplyAndFamilyResource($this->when($isFatherLoaded, $this->father)),
            'mother'   => new UserWithApplyAndFamilyResource($this->when($isMotherLoaded, $this->mother)),
            'partner'  => new UserWithApplyAndFamilyResource($this->when($isPartnerLoaded, $this->partner)),
            'siblings' => UserWithApplyAndFamilyResource::collection($this->when($siblings->count(), $siblings)),
            'children' => UserWithApplyAndFamilyResource::collection($this->when($isFatherLoaded && $isMotherLoaded && $isChildrenLoaded, $this->children))
        ]);
    }
}