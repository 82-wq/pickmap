<?php

namespace App\Traits;


trait UserModelHelpers{


    private function calculateUserBadges($users)
    {
        $badgeCount = 0;
        foreach ($users as $user) {
            $badgeCount += $this->calculateStatusBadge($user->auth_status);
            $badgeCount += $this->calculateStatusBadge($user->education_status);
            $badgeCount += $this->calculateStatusBadge($user->work_experience_status);
            $badgeCount += $this->calculateStatusBadge($user->language_certificate_status);
        }
        return $badgeCount;
    }

    private function calculateStatusBadge($status){
        $badgeCount = 0;
        if ($status === 'rejected'){
            $badgeCount++;
        }elseif ($status === 'more_docs'){
            $badgeCount++;
        }
        return $badgeCount;
    }
}
