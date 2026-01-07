<?php

namespace App\Constants;

class EOIConstant
{
    const SubclassKey = [
        '189',
        '190',
        '491',
        '190_491',
        '491_family',
        '189_491_family',
    ];
    const SubclassKeyValue = [
        '189' => '189',
        '190' => '190',
        '491' => '491',
        '190_491' => '190/491',
        '491_family' => '491 Family',
        '189_491_family' => '189/491 Family',
    ];

    const SubclassStateTerritoryEligibilityKey = [
        '190',
        '491',
        '190_491',
    ];

    const SubclassStateTerritoryEligibilityKeyValue = [
        '190' => '190',
        '491' => '491',
        '190_491' => '190/491',
    ];

    const SubclassHomeaffairsEligibilityKey = [
        '189',
        '491_family',
        '189_491_family',
    ];

    const SubclassHomeaffairsEligibilityKeyValue = [
        '189' => '189',
        '491_family' => '491 Family',
        '189_491_family' => '189/491 Family',
    ];


    const VISA_LIST = ['189','190','491','491 Family sponsor','Federal'];

    const FinalInvitationResultKey = [
        'receive_the_final_invitation',
        'final_invitation_rejection',
        'withdrawal_of_the_applicant',
    ];

    const FinalInvitationResultKeyValue = [
        'receive_the_final_invitation' => 'Receive the final invitation',
        'final_invitation_rejection' => 'Final invitation rejection',
        'withdrawal_of_the_applicant' => 'Withdrawal of the applicant',
    ];



    const EOI_STATUS_IN_PROGRESS = 'in_progress';
    const EOI_STATUS_Withdraw = 'withdraw';
    const EOI_STATUS_Suspended = 'suspended';
    const EOI_STATUS_Lodged = 'lodged';
    const EOI_STATUS = [
       self::EOI_STATUS_IN_PROGRESS,
       self::EOI_STATUS_Withdraw,
       self::EOI_STATUS_Suspended,
       self::EOI_STATUS_Lodged,
    ];

    const EOIStatusKeyValue = [
       self::EOI_STATUS_IN_PROGRESS => 'In progress',
       self::EOI_STATUS_Withdraw => 'Withdraw',
       self::EOI_STATUS_Suspended => 'Suspended',
       self::EOI_STATUS_Lodged => 'Lodged',
    ];

}
