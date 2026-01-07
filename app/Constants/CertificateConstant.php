<?php

namespace App\Constants;
use phpDocumentor\Reflection\Types\Self_;

class CertificateConstant
{
	const communication_relevent = 'relevent';
	const communication_not_relevent = 'not_relevent';

    const status_pending = 'pending';
    const status_rejected = 'rejected';
    const status_accepted = 'accepted';

    const communications = [
      self::communication_relevent,
      self::communication_not_relevent,
    ];


    const Status = [
      self::status_pending,
      self::status_accepted,
      self::status_rejected,
    ];
}
