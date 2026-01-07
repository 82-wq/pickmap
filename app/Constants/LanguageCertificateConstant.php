<?php

namespace App\Constants;

class LanguageCertificateConstant
{
    const IELTS     = 'ielts';
    const TOEFL     = 'toefl';
    const PTE       = 'pte';
    const CAMBRIDGE = 'cambridge';

    const IELTS_ACADEMIC = 'ielts_academic';
    const IELTS_GENERAL = 'ielts_general';
    const TOEFL_IBT = 'toefl_ibt';
    const PTE_ACADEMIC = 'pte_academic';
    const TOEFL_HOME = 'toefl_home';
    const NAATI = 'naati';

    const CERTIFICATES = [
        self::IELTS,
        self::TOEFL,
        self::PTE,
        self::CAMBRIDGE,
        self::IELTS_ACADEMIC,
        self::IELTS_GENERAL,
        self::TOEFL_IBT,
        self::PTE_ACADEMIC,
        self::TOEFL_HOME,
        self::NAATI
    ];

    const LEVELS = [
        'Beginner',
        'Elementary',
        'Pre-Intermediate',
        'Intermediate',
        'Upper-Intermediate',
        'Advanced',
        'Proficient',
    ];

    static function getCertificateItem($key): ?array
    {
        if (empty($key))
            return null;
        return [
            'key'   => $key,
            'label' => __($key)
        ];
    }

    static function getCertificate($certificate){
        if (empty($certificate))
            return null;
        return [
            'key'   => $certificate,
            'label' => __($certificate)
        ];
    }

    const STATE_FUTURE = 'future';
    const STATE_ACTIVE = 'active';
    const STATE_EXPIRED = 'expired';

    const STATES = [
        self::STATE_FUTURE,
        self::STATE_ACTIVE,
        self::STATE_EXPIRED
    ];

    static function getState($state){
        switch ($state){
            case self::STATE_FUTURE:
                return [
                    'key' => self::STATE_FUTURE,
                    'label' => __('language_certificate_future')
                ];
            case self::STATE_ACTIVE:
                return [
                    'key' => self::STATE_ACTIVE,
                    'label' => __('language_certificate_active')
                ];
            case self::STATE_EXPIRED:
                return [
                    'key' => self::STATE_EXPIRED,
                    'label' => __('language_certificate_expired')
                ];
        }
        return null;
    }



    const STATUS_Pending = 'pending';
    const STATUS_Accepted = 'accepted';
    const STATUS_Rejected = 'rejected';
    const STATUES = [
        self::STATUS_Pending,
        self::STATUS_Accepted,
        self::STATUS_Rejected
    ];
}
