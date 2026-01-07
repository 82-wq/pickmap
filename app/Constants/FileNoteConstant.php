<?php

namespace App\Constants;
class FileNoteConstant
{
	const DEPARTMENT_Financial = 'financial';
	const DEPARTMENT_Executive = 'executive';
	const DEPARTMENT_Sale = 'sale';
	const DEPARTMENT_MSA_Academy = 'MSA-academy';
	const DEPARTMENT_PickTalk = 'picktalk';

    const DEPARTMENTS = [
      self::DEPARTMENT_Financial,
      self::DEPARTMENT_Executive,
      self::DEPARTMENT_Sale,
      self::DEPARTMENT_MSA_Academy,
      self::DEPARTMENT_PickTalk,
    ];

    const UNIT_Minutes = 'Minutes';
    const UNIT_Hour = 'Hour';
    const UNIT_Session = 'Session';
    const UNIT_Service = 'Service';

    const UNITS = [
      self::UNIT_Minutes,
      self::UNIT_Hour,
      self::UNIT_Session,
      self::UNIT_Service,
    ];


    const LevelOfImportance_vital = 'vital';
    const LevelOfImportance_important = 'important';
    const LevelOfImportance_normal = 'normal';
    const LevelOfImportance_extension = 'extension';

    const LevelOfImportanceKey = [
        self::LevelOfImportance_vital,
        self::LevelOfImportance_important,
        self::LevelOfImportance_normal,
        self::LevelOfImportance_extension,
    ];

    const LevelOfImportanceKeyValue = [
        self::LevelOfImportance_vital => 'vital',
        self::LevelOfImportance_important => 'important',
        self::LevelOfImportance_normal => 'normal',
        self::LevelOfImportance_extension => 'Extension',
    ];


}
