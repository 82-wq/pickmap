<?php

namespace App\Constants;

class UserMilitaryConstant
{
    const STATUS_DONT_HAVE   = 'dont_have';
    const STATUS_FINISHED    = 'finished';
    const STATUS_MEDICAL     = 'medical';
    const STATUS_NON_MEDICAL = 'non-medical';

    private const PREFIX = 'military_';

    const TYPE_OF_STATUS = [
        self::STATUS_DONT_HAVE => self::PREFIX.self::STATUS_DONT_HAVE,
        self::STATUS_FINISHED => self::PREFIX.self::STATUS_FINISHED,
        self::STATUS_MEDICAL=> self::PREFIX.self::STATUS_MEDICAL,
        self::STATUS_NON_MEDICAL=> self::PREFIX.self::STATUS_NON_MEDICAL,
    ];

    const STATUS_OF_FOR_VALIDATION = 'in:' . self::STATUS_DONT_HAVE . ',' . self::STATUS_FINISHED . ',' . self::STATUS_MEDICAL . ',' . self::STATUS_NON_MEDICAL;

    static public function getItem($key)
    {
        if (empty($key)) return null;
        return [
            'key' => $key,
            'label' => __(self::TYPE_OF_STATUS[$key])
        ];
    }
}

