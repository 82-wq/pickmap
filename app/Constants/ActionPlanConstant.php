<?php

namespace App\Constants;

use phpDocumentor\Reflection\Types\Self_;
use phpseclib3\Crypt\EC\Curves\secp112r1;

class ActionPlanConstant
{
    const Status_Complete      = 'complete';
    const Status_Process       = 'process';
    const Status_Reject       = 'reject';
    const Status_Finished_Deadline_Passed = 'finished_deadline_passed';
    const Status_Not_Finished_Deadline_Passed = 'not_finished_deadline_passed';
    const STATUS_PASSED_DEADLINE = 'passed_deadline';

    const Status              = [
        self::Status_Complete,
        self::Status_Process,
        self::Status_Finished_Deadline_Passed,
        self::Status_Not_Finished_Deadline_Passed,
        self::STATUS_PASSED_DEADLINE,
        self::Status_Reject,
    ];

    const StatusKeyValue              = [
        self::Status_Complete => "complete",
        self::Status_Process => "process",
        self::Status_Reject => "Reject Request",
       // self::Status_Finished_Deadline_Passed => "finished_deadline_passed",
        //self::Status_Not_Finished_Deadline_Passed => "not_finished_deadline_passed",
//        self::STATUS_PASSED_DEADLINE => "passed_deadline",
    ];


    const Priority_low = 'low';
    const Priority_medium = 'medium';
    const Priority_high = 'high';
    const Prioritis = [
        self::Priority_low,
        self::Priority_medium,
        self::Priority_high,
    ];

    const UserActionType = [
        ''
    ];

    const TYPE_Financial = 'Financial';
    const TYPE_Job_documents = 'Job documents';
    const TYPE_Registration_of_assessment = 'Registration of assessment';
    const TYPE_Deadline_for_comment_by_the_evaluating_organization = 'Deadline for comment by the evaluating organization';
    const TYPE_Referral = 'Referral';
    const TYPE_assign_new_file = 'assign_new_file';
    const TYPE_sop_gs_writing = 'sop_gs_writing';
    const TYPE_call_request = 'call_request';
    const TYPE_check_visa_lodge = 'check_visa_lodge';
    const TYPE_MSA_Site = 'MSA_Site';

    const EOI = 'EOI';
    const CheckSentToAgent = 'CheckSentToAgent';
    const CheckStudentVisa = 'CheckStudentVisa';

    const TYPES = [
        self::TYPE_Financial,
        self::TYPE_Job_documents,
        self::TYPE_Registration_of_assessment,
        self::TYPE_Referral,
        self::EOI,
        self::CheckStudentVisa,
        self::CheckSentToAgent,
        self::TYPE_assign_new_file,
        self::TYPE_sop_gs_writing,
        self::TYPE_call_request,
        self::TYPE_check_visa_lodge,
        self::TYPE_MSA_Site,
        self::TYPE_Deadline_for_comment_by_the_evaluating_organization,
    ];

    const TypeInRole = self::TYPE_Financial . ',' . self::TYPE_Job_documents  . ',' . self::TYPE_Registration_of_assessment . ',' . self::TYPE_Referral . ','. self::EOI . ','. self::CheckStudentVisa . ','. self::CheckSentToAgent . ','. self::TYPE_assign_new_file;
}

