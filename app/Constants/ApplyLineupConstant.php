<?php

namespace App\Constants;

class ApplyLineupConstant
{
    const cronjob_Open = 'open';
    const cronjob_Close = 'close';

    const CronJobs = [
        self::cronjob_Open,
        self::cronjob_Close,
    ];
}

