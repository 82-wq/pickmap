<?php

namespace App\Constants;

class InvitationsConstant
{
    const SubclassKey = [
        '189',
        '190',
        '491',
        '491_family',
    ];
    const SubclassKeyValue = [
        '189' => '189',
        '190' => '190',
        '491' => '491',
        '491_family' => '491 Family',
    ];

    const VISA_LIST = ['189','190','491','491 Family sponsor','Federal'];
    const StateKey = [
        'VIC',
        'TAS',
        'SA',
        'QLD',
        'NT',
        'NSW',
        'ACT',
        'WA',
    ];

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

    const LodgeStatusOfCaseKey = [
        'the_visa_was_lodged',
        'withdrawal_of_the_applicant',
    ];

    const LodgeStatusOfCaseKeyValue = [
        'the_visa_was_lodged' => 'The visa was lodged',
        'withdrawal_of_the_applicant' => 'Withdrawal of the applicant',
    ];

    const VisaResultKey = [
        'received',
        'rejected',
    ];
    const VisaResultKeyValue = [
        'received' => 'Visa received',
        'rejected' => 'The visa was rejected',
    ];
}
