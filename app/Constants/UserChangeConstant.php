<?php

namespace App\Constants;

class UserChangeConstant
{
    const FIRST_NAME = 'first_name';
    const LAST_NAME  = 'last_name';
    const BIRTH_DATE = 'birth_date';

    const TYPES = [
        self::FIRST_NAME,
        self::LAST_NAME,
        self::BIRTH_DATE
    ];

    const TYPES_FOR_VALIDATION = 'in:'.self::FIRST_NAME.','.self::LAST_NAME.','.self::BIRTH_DATE;
}

