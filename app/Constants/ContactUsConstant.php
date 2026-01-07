<?php

namespace App\Constants;
class ContactUsConstant
{
	const STATUS_New   = 'New';
	const STATUS_Answered= 'Answered';
	const STATUSES           = [
		self::STATUS_New,
		self::STATUS_Answered,
	];
}