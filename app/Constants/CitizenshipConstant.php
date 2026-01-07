<?php

namespace App\Constants;

class CitizenshipConstant
{
    const TYPE_CITIZENSHIP = 'citizenship';
    const TYPE_PERMANENT_RESIDENCY = 'pr';

    const STATUS_ACCEPTED = 'accepted';
    const STATUS_FAILED = 'failed';
    const STATUS_WAITING = 'waiting';

    const TYPES_FOR_VALIDATION = 'in:'.self::TYPE_CITIZENSHIP.','.self::TYPE_PERMANENT_RESIDENCY;
    const STATUS_FOR_VALIDATION = 'in:'.self::STATUS_ACCEPTED.','.self::STATUS_FAILED.','.self::STATUS_WAITING;
}
