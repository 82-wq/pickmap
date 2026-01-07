<?php

namespace App\Constants;

class BusinessInformationConstant
{
    const Nominated_by = [1];


    const State_status = [
        'It is regional',
        'It is not regional',
        'not defined yet',
    ];
    const Business_type = [
        'Newly Established business',
        'Purchase existing business',
        'Joined existing business',
        'Setting up a new franchise branch',
        'Purchase existing franchise',
    ];
    const Plan_to_apply = [
        'Based on investment',
        'Based on employees hiring',
        'Based on both investment & employees hiring',
    ];
    const Employee_status = [
        'Part-time',
        'Full-time',
    ];

    const MigrationAgentCommentDepartments = [
      'Executive'
    ];
}
