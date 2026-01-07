<?php

namespace App\Constants;

use phpDocumentor\Reflection\Types\Self_;
use phpseclib3\Crypt\EC\Curves\secp112r1;

class GapConstant
{
    const Status_pending      = 'pending';
    const Status_accepted       = 'accepted';
    const Status_rejected       = 'rejected';

    const Status              = [
        self::Status_pending,
        self::Status_accepted,
        self::Status_rejected,
    ];

}

