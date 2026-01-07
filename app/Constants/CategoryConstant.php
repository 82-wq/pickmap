<?php

namespace App\Constants;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Gap;
use App\Models\LanguageCertificate;
use App\Models\User;
use App\Models\UserAssessment;
use App\Models\UserMilitary;
use App\Models\UserVisaHistory;
use App\Models\WorkExperience;

class CategoryConstant
{

    const IDENTITY_CATEGORY_ID = 56;


    const DOCUMENTS_VISA_KEY = 'visa';
    const DOCUMENTS_USER_KEY = 'user';
    const DOCUMENTS_WORK_EXPERIENCE_KEY = 'work_experience';
    const DOCUMENTS_EDUCATION_KEY = 'education';
    const DOCUMENTS_LANGUAGE_CERTIFICATE_KEY = 'language_certificate';
    const DOCUMENTS_GAP_KEY = 'gap';
    const DOCUMENTS_MILITARY_KEY = 'military';
    const DOCUMENTS_USER_VISA_HISTORY_KEY = 'user_visa_history';
    const DOCUMENTS_USER_ASSESSMENT_KEY = 'user_assessment';
    const DOCUMENTS_CERTIFICATE_KEY = 'Certificate';

    const DOCUMENTS_VISA = 'documents_visa';
    const DOCUMENTS_USER = 'documents_user';
    const DOCUMENTS_WORK_EXPERIENCE = 'documents_work_experience';
    const DOCUMENTS_EDUCATION = 'documents_education';
    const DOCUMENTS_LANGUAGE_CERTIFICATE = 'documents_language_certificate';
    const DOCUMENTS_GAP = 'documents_gap';
    const DOCUMENTS_MILITARY = 'documents_military';
    const DOCUMENTS_USER_VISA_HISTORY = 'documents_user_visa_history';
    const DOCUMENTS_USER_ASSESSMENT = 'documents_user_assessment';
    const DOCUMENTS_CERTIFICATE = 'certificate';

    const INSTALLMENTS = 'installments';
    const LINEUPS = 'lineups';
    const DOCUMENT = 'documents';

    const DOCUMENTS = [
        self::DOCUMENTS_VISA_KEY => self::DOCUMENTS_VISA,
        self::DOCUMENTS_USER_KEY => self::DOCUMENTS_USER,
        self::DOCUMENTS_WORK_EXPERIENCE_KEY => self::DOCUMENTS_WORK_EXPERIENCE,
        self::DOCUMENTS_LANGUAGE_CERTIFICATE_KEY => self::DOCUMENTS_LANGUAGE_CERTIFICATE,
        self::DOCUMENTS_EDUCATION_KEY => self::DOCUMENTS_EDUCATION,
        self::DOCUMENTS_GAP_KEY => self::DOCUMENTS_GAP,
        self::DOCUMENTS_MILITARY_KEY => self::DOCUMENTS_MILITARY,
        self::DOCUMENTS_USER_VISA_HISTORY_KEY => self::DOCUMENTS_USER_VISA_HISTORY,
        self::DOCUMENTS_USER_ASSESSMENT_KEY => self::DOCUMENTS_USER_ASSESSMENT,
        self::DOCUMENTS_CERTIFICATE => self::DOCUMENTS_CERTIFICATE,
    ];

    const MODELS = [
        self::DOCUMENTS_USER_KEY => User::class,
        self::DOCUMENTS_WORK_EXPERIENCE_KEY => WorkExperience::class,
        self::DOCUMENTS_LANGUAGE_CERTIFICATE_KEY => LanguageCertificate::class,
        self::DOCUMENTS_EDUCATION_KEY => Education::class,
        self::DOCUMENTS_GAP_KEY => Gap::class,
        self::DOCUMENTS_MILITARY_KEY => UserMilitary::class,
        self::DOCUMENTS_USER_VISA_HISTORY_KEY => UserVisaHistory::class,
        self::DOCUMENTS_USER_ASSESSMENT_KEY => UserAssessment::class,
        self::DOCUMENTS_CERTIFICATE => Certificate::class,

    ];

    const ModelName = [
        self::INSTALLMENTS,
        self::LINEUPS,
        self::DOCUMENT,
        self::DOCUMENTS_CERTIFICATE,
        self::DOCUMENTS_VISA,
        self::DOCUMENTS_USER,
        self::DOCUMENTS_WORK_EXPERIENCE,
        self::DOCUMENTS_LANGUAGE_CERTIFICATE,
        self::DOCUMENTS_EDUCATION,
        self::DOCUMENTS_GAP,
        self::DOCUMENTS_MILITARY,
        self::DOCUMENTS_USER_VISA_HISTORY,
        self::DOCUMENTS_USER_ASSESSMENT,
    ];

    const DOCUMENTS_FOR_VALIDATION = 'in:' . self::DOCUMENTS_USER_ASSESSMENT_KEY . ',' . self::DOCUMENTS_VISA_KEY . ',' . self::DOCUMENTS_USER_KEY . ',' . self::DOCUMENTS_WORK_EXPERIENCE_KEY . ',' . self::DOCUMENTS_LANGUAGE_CERTIFICATE_KEY . ',' . self::DOCUMENTS_EDUCATION_KEY . ',' . self::DOCUMENTS_GAP_KEY . ',' . self::DOCUMENTS_MILITARY_KEY . ',' . self::DOCUMENTS_USER_VISA_HISTORY_KEY . ','.self::DOCUMENTS_CERTIFICATE;
}
