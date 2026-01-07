<?php

namespace App\Constants;

class EvaluatorFeeConstant
{
	const PAYMENT_TYPE_Hourly  = 'Hourly';
	const PAYMENT_TYPE_Fixed  = 'Fixed';

	const PAYMENT_TYPES  = [
		self::PAYMENT_TYPE_Hourly,
		self::PAYMENT_TYPE_Fixed,
	];

    const PAYER_TYPE_Visapick  = 'Visapick';
    const PAYER_TYPE_Personal  = 'Client';

    const PAYER_TYPES  = [
        self::PAYER_TYPE_Visapick,
        self::PAYER_TYPE_Personal,
    ];

    const STATUS_Unpaid =  "Unpaid";
    const STATUS_DepositRequest =  "DepositRequest";
    const STATUS_DifficultyPaying =  "DifficultyPaying";
    const STATUS_PaidAndReceipt =  "PaidAndReceipt";

    const STATUSES =  [
        self::STATUS_Unpaid,
        self::STATUS_DepositRequest,
        self::STATUS_DifficultyPaying,
        self::STATUS_PaidAndReceipt,
    ];


}
