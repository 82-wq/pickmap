<?php

namespace App\Constants;

class MediaConstant
{
    const STATUS_NOT_SEND = 'notsend';
    const STATUS_PENDING = 'pendding';
    const STATUS_ACCEPT = 'accept';
    const STATUS_REJECT = 'reject';


    const STATUS_no_one = 'no one';
    const STATUS_submit = 'submit';
    const STATUS_not_submit = 'not submit';



    const STATUSES    = [
        self::STATUS_NOT_SEND,
        self::STATUS_PENDING,
        self::STATUS_ACCEPT,
        self::STATUS_REJECT,
    ];

    const STATUSES_SUBMIT    = [
        self::STATUS_no_one,
        self::STATUS_submit,
        self::STATUS_not_submit,
    ];

}