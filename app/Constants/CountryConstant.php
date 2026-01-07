<?php

namespace App\Constants;
class CountryConstant
{
    const IRAN_COUNTRY_ID = 103;
    const AUSTRALIA_COUNTRY_ID = 14;
    const AUSTRALIA_NAME = 'Australia';



	const STATUS_AVAILABLE   = 'available';
	const STATUS_UNAVAILABLE = 'unavailable';
	const STATUSES           = [
		self::STATUS_AVAILABLE,
		self::STATUS_UNAVAILABLE,
	];
}
