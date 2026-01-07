<?php

namespace App\Constants;
class SurveyConstant
{
	const TYPE_INPUT = 'input';
	const TYPE_RADIO = 'radio';
    const SURVEY_QUESTION_TYPES = [
      self::TYPE_INPUT,
      self::TYPE_RADIO,
    ];


    const IS_ACTIVE = 1;
    const IS_NOT_ACTIVE = 0;
    const IS_ACTIVE_OR_NOT_FILTER = [
        1 => 'فعال',
        0 => 'غیر فعال',
    ];
}
