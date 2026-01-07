<?php

namespace App\Constants;

class UserItemConstant
{
    const STATUS_WAITING = 'waiting';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_NOT_ACCEPTED = 'notAccepted';
    const STATUSES    = [
        self::STATUS_WAITING,
        self::STATUS_ACCEPTED,
        self::STATUS_NOT_ACCEPTED,
    ];


}