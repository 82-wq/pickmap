<?php

namespace App\Constants;

class AddressConstant
{
    const Status_Waiting      = 'waiting';
    const Status_Accepted     = 'accepted';
    const Status_Not_Accepted = 'notAccepted';
    const Status              = [
        self::Status_Waiting,
        self::Status_Accepted,
        self::Status_Not_Accepted,
    ];
}

