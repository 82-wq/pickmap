<?php

namespace App\Constants;


use phpDocumentor\Reflection\Types\Self_;

class WorkExperienceConstant
{
    const USED_FOR_JUST_RESUME        = 'just_resume';
    const USED_FOR_JUST_ASSESSMENT    = 'just_assessment';
    const USED_FOR_EOI                = 'eoi';
    const USED_FOR_IMMIGRATION_OFFICE = 'immigration_office';
    const USED_FOR_ALL                = 'all';
    const USED_FOR_STUDENT_VISA       = 'student_visa';
    const USED_FOR_LIST = [
        self::USED_FOR_JUST_RESUME,
        self::USED_FOR_JUST_ASSESSMENT,
        self::USED_FOR_EOI,
        self::USED_FOR_IMMIGRATION_OFFICE,
        self::USED_FOR_STUDENT_VISA,
        self::USED_FOR_ALL,
    ];


    static function getUsedForList(): array
    {
        return array_map(function ($item) {
            return self::createUsedForItem($item);
        }, self::USED_FOR_LIST);

    }

    static function createUsedForItem($key): ?array
    {
        if (empty($key))
            return null;
        return [
            'key'   => $key,
            'title' => __($key)
        ];
    }

    const USER_FOR_FOR_VALIDATION = 'in:' . self::USED_FOR_JUST_RESUME . ',' . self::USED_FOR_JUST_ASSESSMENT . ',' . self::USED_FOR_EOI . ',' . self::USED_FOR_IMMIGRATION_OFFICE. ',' . self::USED_FOR_STUDENT_VISA .',' . self::USED_FOR_ALL;

    const TYPE_PART_TIME = 'part_time';
    const TYPE_FULL_TIME = 'full_time';
    const TYPES = [
        self::TYPE_PART_TIME,
        self::TYPE_FULL_TIME,
    ];


    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';

    const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
    ];

}
