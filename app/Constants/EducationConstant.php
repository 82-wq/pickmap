<?php

namespace App\Constants;

class EducationConstant
{
    const DONT_HAVE          = 'dont_have';
    const PRIMARY_SCHOOL     = 'primary_school';
    const FIRST_HIGH_SCHOOL  = 'first_high_school';
    const DIPLOMA            = 'diploma';
    const PRE_COLLEGE        = 'pre-college';
    const ASSOCIATE          = 'associate';
    const BACHELOR           = 'bachelor';
    const MASTER             = 'master';
    const PHD                = 'phd';
    const OTHER_CERTIFICATES = 'other_certificates';
    const OTHER_type10 = 'type10';
    const OTHER_type11 = 'type11';
    const OTHER_type12 = 'type12';
    const Specialization_course = 'specialization_course';

    const CERTIFICATES = [
        self::DONT_HAVE,
        self::PRIMARY_SCHOOL,
        self::FIRST_HIGH_SCHOOL,
        self::OTHER_type10,
        self::OTHER_type11,
        self::OTHER_type12,
        self::DIPLOMA,
        self::PRE_COLLEGE,
        self::ASSOCIATE,
        self::BACHELOR,
        self::MASTER,
        self::PHD,
        self::OTHER_CERTIFICATES,
        self::Specialization_course,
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

    const CERTIFICATES_FOR_VALIDATION = 'in:' . self::DONT_HAVE . ',' . self::PRIMARY_SCHOOL . ',' . self::FIRST_HIGH_SCHOOL . ',' . self::DIPLOMA . ',' . self::PRE_COLLEGE . ',' . self::ASSOCIATE . ',' . self::BACHELOR . ',' . self::MASTER . ',' . self::PHD . ',' . self::OTHER_CERTIFICATES.','.self::Specialization_course;


    const DEGREE_TYPE_FULL_TIME = 'full_time';
    const DEGREE_TYPE_PART_TIME = 'part_time';

    const DEGREE_TYPES = [
        self::DEGREE_TYPE_FULL_TIME,
        self::DEGREE_TYPE_PART_TIME
    ];

    static function getDegreeList(): array
    {
        return array_filter(array_map(function ($item) {
            return self::getItem($item);
        }, self::DEGREE_TYPES));
    }

    static function getItem($key): ?array
    {
        if (empty($key))
            return null;
        return [
            'key'   => $key,
            'label' => __($key)
        ];
    }

    const DEGREE_TYPE_FOR_VALIDATION = 'in:' . self::DEGREE_TYPE_FULL_TIME . ',' . self::DEGREE_TYPE_PART_TIME;


    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUES = [
      self::STATUS_PENDING,
      self::STATUS_ACCEPTED,
      self::STATUS_REJECTED,
    ];
}
