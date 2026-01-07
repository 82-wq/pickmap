<?php

namespace App\Constants;

use App\Models\Education;
use App\Models\LanguageCertificate;
use App\Models\User;
use App\Models\WorkExperience;

class UserMediaConstant
{
    const STATUS_PENDING  = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_accepted_send_translation = 'accepted_send_translation';


    const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
        self::STATUS_accepted_send_translation,
    ];

    const STATUSES_FOR_VALIDATION = 'in:' . self::STATUS_PENDING . ',' . self::STATUS_ACCEPTED . ',' . self::STATUS_REJECTED . ','.self::STATUS_accepted_send_translation;
//
//
//    const MEDIAABLE_TYPE_USER                 = 'user';
//    const MEDIAABLE_TYPE_WORK_EXPERIENCE      = 'work_experience';
//    const MEDIAABLE_TYPE_LANGUAGE_CERTIFICATE = 'language_certificate';
//    const MEDIAABLE_TYPE_EDUCATION            = 'education';
//
//    const MEDIAABLE_TYPE_FOR_VALIDATION = 'in:' . self::MEDIAABLE_TYPE_USER . ',' . self::MEDIAABLE_TYPE_WORK_EXPERIENCE . ',' . self::MEDIAABLE_TYPE_LANGUAGE_CERTIFICATE . ',' . self::MEDIAABLE_TYPE_EDUCATION;
//
//    static function findMediaableTypeByCategoryName($category){
//        switch ($category){
//            case self::MEDIAABLE_TYPE_USER:
//                return User::class;
//            case self::MEDIAABLE_TYPE_WORK_EXPERIENCE:
//                return WorkExperience::class;
//            case self::MEDIAABLE_TYPE_LANGUAGE_CERTIFICATE:
//                return LanguageCertificate::class;
//            case self::MEDIAABLE_TYPE_EDUCATION:
//                return Education::class;
//            default:
//                return '';
//        }
//    }
//
//
//    static function findCategoryIdByCategoryName($category){
//        switch ($category){
//            case self::MEDIAABLE_TYPE_USER:
//                return DocumentConstant::IDENTITY_CATEGORY_ID;
//            case self::MEDIAABLE_TYPE_WORK_EXPERIENCE:
//                return DocumentConstant::WORK_EXPERIENCE_CATEGORY_ID;
//            case self::MEDIAABLE_TYPE_LANGUAGE_CERTIFICATE:
//                return DocumentConstant::LANGUAGE_CERTIFICATE_CATEGORY_ID;
//            case self::MEDIAABLE_TYPE_EDUCATION:
//                return DocumentConstant::EDUCATION_CATEGORY_ID;
//            default:
//                return -1;
//        }
//    }
}
