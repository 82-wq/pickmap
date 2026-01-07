<?php

namespace App\Constants;

class IntroductionConstant
{
    const STATUS_BASE = 'introductions';
    const STATUS_WAITING = 'waiting';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_NOT_ACCEPTED = 'notAccepted';
    const STATUS_NO_ACTION = 'noAction';
    const STATUS_ProcessingInTheReferralUnit = 'ProcessingInTheReferralUnit';
    const STATUS_ReferralToSpecializedUnit = 'ReferralToSpecializedUnit';
    const STATUS_ReferralToFinanceTeam = 'ReferralToFinanceTeam';
   // const STATUS_PROCESSING = 'processing';
    const STATUS_COMMISSION = 'commission';
    const STATUSES    = [
        self::STATUS_NO_ACTION => self::STATUS_BASE.self::STATUS_NO_ACTION,
        self::STATUS_ProcessingInTheReferralUnit => self::STATUS_BASE.self::STATUS_ProcessingInTheReferralUnit,
        self::STATUS_ReferralToSpecializedUnit => self::STATUS_BASE.self::STATUS_ReferralToSpecializedUnit,
       // self::STATUS_PROCESSING => self::STATUS_BASE.self::STATUS_PROCESSING,
        self::STATUS_NOT_ACCEPTED => self::STATUS_BASE.self::STATUS_NOT_ACCEPTED,
        self::STATUS_COMMISSION => self::STATUS_BASE.self::STATUS_COMMISSION,
    ];

    const STATUS_VALIDATION = 'in:'.self::STATUS_NO_ACTION.','.self::STATUS_ProcessingInTheReferralUnit.','.self::STATUS_ReferralToSpecializedUnit.','.self::STATUS_NOT_ACCEPTED.','.self::STATUS_COMMISSION;


    const PAID_STATUS_PENDING = 'pending';
    const PAID_STATUS_PAID = 'paid';
    const PAID_STATUS_CANCELLED = 'cancelled';

    const PAID_STATUS = [
        self::PAID_STATUS_PENDING => self::STATUS_BASE.self::PAID_STATUS_PENDING,
        self::STATUS_ReferralToFinanceTeam => self::STATUS_BASE.self::STATUS_ReferralToFinanceTeam,
        self::PAID_STATUS_PAID => self::STATUS_BASE.self::PAID_STATUS_PAID,
        self::PAID_STATUS_CANCELLED => self::STATUS_BASE.self::PAID_STATUS_CANCELLED,
    ];

    const PAID_STATUS_VALIDATION = 'in:'.self::PAID_STATUS_PENDING.','.self::PAID_STATUS_PAID.','.self::PAID_STATUS_CANCELLED.','.self::STATUS_ReferralToFinanceTeam;


}
