<?php

namespace App\Constants;

class ItemConstant
{
    const TYPE_TEXT     = 'text';
    const TYPE_CHECKBOX = 'checkbox';
    const TYPE_INPUT    = 'input';
    const TYPE_SELECT   = 'select';
    const TYPE_FILE     = 'file';
    const TYPE_DATE     = 'date';
    const TYPES         = [
        self::TYPE_TEXT,
        self::TYPE_CHECKBOX,
        self::TYPE_INPUT,
        self::TYPE_SELECT,
        self::TYPE_FILE,
        self::TYPE_DATE,
    ];


}