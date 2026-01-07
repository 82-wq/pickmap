<?php

namespace App\Constants;

class SuccessWayConstant
{
    const SuccessWayCategory_TYPE_reward      = 'reward';
    const SuccessWayCategory_TYPE_target      = 'target';

    const SuccessWayCategory_TYPES              = [
        self::SuccessWayCategory_TYPE_reward,
        self::SuccessWayCategory_TYPE_target,
    ];


    const UserSuccessWayStep_STATUS_TODO = 'TODO';
    const UserSuccessWayStep_STATUS_DONE = 'DONE';

    const UserSuccessWayStep_STATUSES              = [
        self::UserSuccessWayStep_STATUS_TODO,
        self::UserSuccessWayStep_STATUS_DONE,
    ];
}

