<?php

namespace App\Constants;

use phpDocumentor\Reflection\Types\Self_;
use phpseclib3\Crypt\EC\Curves\secp112r1;

class DependentConstant
{
    const relative_father      = 'father';
    const relative_mother      = 'mother';
    const relative_sister      = 'sister';
    const relative_brother      = 'brother';
    const relative_step_father      = 'step_father';
    const relative_mother_in_law      = 'mother_in_law';
    const relative_half_sister     = 'half_sister';
    const relative_half_brother     = 'half_brother';


    const relatives              = [
        self::relative_father,
        self::relative_mother,
        self::relative_sister,
        self::relative_brother,
        self::relative_step_father,
        self::relative_mother_in_law,
        self::relative_half_sister,
        self::relative_half_brother,
    ];


    //dependent_certificate_changes
    const type_first_name = 'first_name';
    const type_last_name = 'last_name';
    const type_birth_date = 'birth_date';
    const type_naati = 'naati';

    const types              = [
        self::type_first_name,
        self::type_last_name,
        self::type_birth_date,
        self::type_naati,
    ];


    // dependent_citizenships
    const status_accepted = 'accepted';
    const status_failed = 'failed';
    const status_waiting = 'waiting';

    const status              = [
        self::status_accepted,
        self::status_failed,
        self::status_waiting,
    ];
}

