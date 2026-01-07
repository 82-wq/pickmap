<?php

namespace App\Constants;

class VisaConstant
{
	const TYPE_188 = '188';
	const TYPE_888    = '888';
	const Types           = [
		self::TYPE_188,
		self::TYPE_888,
	];

	const ExecutiveSteps = 'ExecutiveSteps';
	const AccountingSteps    = 'AccountingSteps';
	const For           = [
		self::ExecutiveSteps,
		self::AccountingSteps,
	];

    const Category_Skill = 'skill';
    const Category_Student = 'student';
    const Category_Business = 'business';
    const Category_SponsorShip = 'sponsorship';
    const Category_Other = 'other';
    const Categories = [
      self::Category_Skill,
      self::Category_Student,
      self::Category_Business,
      self::Category_SponsorShip,
      self::Category_Other,
    ];
}
