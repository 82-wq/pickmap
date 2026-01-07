<?php

namespace App\Constants;

class AustralianFamilyConstant
{
    const PARTNER         = 'partner';
    const CHILD           = 'child';
    const FATHER          = 'father';
    const MOTHER          = 'mother';
    const BROTHER         = 'brother';
    const SISTER          = 'sister';
    const GRAND_FATHER    = 'grand_father';
    const GRAND_MOTHER    = 'grand_mother';
    const FATHERS_BROTHER = 'fathers_brother';
    const MOTHERS_BROTHER = 'mothers_brother';
    const FATHERS_SISTER  = 'fathers_sister';
    const MOTHERS_SISTER  = 'mothers_sister';

    const RELATIONS = [
        self::PARTNER,
        self::CHILD,
        self::FATHER,
        self::MOTHER,
        self::BROTHER,
        self::SISTER,
        self::GRAND_FATHER,
        self::GRAND_MOTHER,
        self::FATHERS_BROTHER,
        self::MOTHERS_BROTHER,
        self::FATHERS_SISTER,
        self::MOTHERS_SISTER
    ];

    const RELATIONS_FOR_VALIDATION = 'in:' . self::PARTNER. ',' . self::CHILD . ','. self::FATHER . ',' . self::MOTHER . ',' . self::BROTHER . ',' . self::SISTER . ',' . self::GRAND_FATHER . ',' . self::GRAND_MOTHER . ',' . self::FATHERS_BROTHER . ',' . self::MOTHERS_BROTHER . ',' . self::FATHERS_SISTER . ',' . self::MOTHERS_SISTER;
}

