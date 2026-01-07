<?php

namespace App\Constants;

class FamilyConstant
{
    const PARTNER = 'partner';
    const CHILD = 'child';
    const FATHER = 'father';
    const MOTHER = 'mother';

    const FAMILY_RELATION_TYPES_FOR_VALIDATION = 'in:'.self::PARTNER.','.self::CHILD.','.self::MOTHER.','.self::FATHER;
}

