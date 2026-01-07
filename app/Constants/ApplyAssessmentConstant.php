<?php

namespace App\Constants;

class ApplyAssessmentConstant
{

    const AssessmentResult_positive = 'positive';
    const AssessmentResult_negative = 'negative';

    const AssessmentResultKey = [
        self::AssessmentResult_positive,
        self::AssessmentResult_negative,
    ];

    const AssessmentResultKeyValue = [
        self::AssessmentResult_positive => 'Positive',
        self::AssessmentResult_negative => 'Negative',
    ];

    const AssessmentScoreKey = [
        'advanced_diploma_degree',
        'bachelor_degree',
        'master_degree',
        'doctoral_degree',
    ];

    const AssessmentScoreKeyValue = [
        'advanced_diploma_degree' => 'Advanced Diploma Degree',
        'bachelor_degree' => 'Bachelor Degree',
        'master_degree' => 'Master Degree',
        'doctoral_degree' => 'Doctoral Degree',
    ];


    const AssessmentWorkExperienceScoreCountry_Australis = 'Australia';
    const AssessmentWorkExperienceScoreCountry_Overseas = 'Overseas';
    const AssessmentWorkExperienceScoreCountryKey = ['Australia', 'Overseas'];


    const reason_of_negative_client_or_employer_evaluation = 'client_or_employer_evaluation';
    const reason_of_negative_evaluation_of_technical_items = 'evaluation_of_technical_items';

    const reason_of_negative_KEY =[
      self::reason_of_negative_client_or_employer_evaluation,
      self::reason_of_negative_evaluation_of_technical_items,
    ];
    const reason_of_negative_KEY_value =[
      self::reason_of_negative_client_or_employer_evaluation => 'ناشی از ارزیابی کلاینت یا کارفرما',
      self::reason_of_negative_evaluation_of_technical_items => 'ناشی از ارزیابی موارد فنی',
    ];

    const score_study_in_aus_key = [
      'two_years_study',
      'two_years_study_reginald',
    ];

    const score_study_in_aus_key_value = [
      'two_years_study' => '۲ سال تحصیل',
      'two_years_study_reginald' => '۲ سال تحصیل در رجینال',
    ];
}

