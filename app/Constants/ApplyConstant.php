<?php

namespace App\Constants;

class ApplyConstant
{
    const Status_Open = 'open';
    const Status_Canceled = 'canceled';
    const Status_Granted = 'granted';
    const Status_Rejected = 'rejected';
    const Status_Receive_the_assessment = 'receive_the_assessment';
    const Status_Refused = 'refused';
    const Status_Pend = 'pend';
    const Status_Rescinded = 'rescinded';

    const Status_Hold = 'hold';
    const Status_In_progress = 'in_progress';

    const Status_Fake = 'fake';
    const Status_Close = 'close';
    const Status = [
        self::Status_Open,
        self::Status_Canceled,
        self::Status_Granted,
        self::Status_Rejected,
        self::Status_Receive_the_assessment,
        self::Status_Hold,
        self::Status_In_progress,
        self::Status_Refused,
        self::Status_Pend,
        self::Status_Rescinded,
//        self::Status_Close,
//        self::Status_Fake,
    ];

    const statusKeyValue = [
//        self::Status_Open => 'Open',
        self::Status_In_progress => 'In progress',
        self::Status_Granted => 'Granted',
        self::Status_Refused => 'Refused',
        self::Status_Pend => 'Pend',
        self::Status_Rescinded => 'Rescinded',

//        self::Status_Canceled => 'Cancel',
//        self::Status_Rejected => 'Reject',
//        self::Status_Receive_the_assessment => 'Assessment',
//        self::Status_Hold => 'Hold',
    ];


    const contract_status_in_progress = 'in progress';
    const contract_status_cancel = 'cancel';
    const contract_status_end_of_contract = 'end of contract';
    const contract_status_contract_extension = 'contract extension';
    const contract_status_open = 'open';
    const contract_status_close = 'close';
    const contract_status_terminated = 'terminated';
    const contract_status = [
        self::contract_status_open,
        self::contract_status_close,
        self::contract_status_terminated,
    ];
    const contractStatusKeyValue = [
        self::contract_status_open => 'Open',
        self::contract_status_close => 'Close',
        self::contract_status_terminated => 'Terminated',
    ];


    const MainPerson_Man = 'man';
    const MainPerson_Woman = 'woman';
    const MainPerson_Both = 'both';

    const MainPerson = [
        self::MainPerson_Man,
        self::MainPerson_Woman,
        self::MainPerson_Both,
    ];

    const ContractType_Dollar = 'Dollar';
    const ContractType_Rial = 'Rial';
    const ContractType = [
        self::ContractType_Dollar,
        self::ContractType_Rial,
    ];


    const WithOut_Instalment = 'instalment';
    const WithOut_Reservation = 'reservation';

    const WithOut_StepExecutive = 'executiveStep';
    const WithOut_StepAccounting = 'accountingStep';

    const WithOut_ApplyLineup = 'applyLineup';
    const WithOut_Media = 'media';
    const WithOut_SendMedia = 'sendMedia';
    const Have_Children_Over21 = 'haveChildrenOver21';
    const Have_Children_Over22 = 'haveChildrenOver22';
    const Need_Confirm_By_User = 'needConfirmByUser';

    const WithOut = [
        self::WithOut_Instalment => 'Those for whom no installment has been entered',
        self::WithOut_Reservation => 'Those to whom no 5X is assigned',
        self::WithOut_ApplyLineup => 'Those for whom no important dates have been recorded',
        self::WithOut_Media => 'Those to whom no evidence has been assigned',
        self::WithOut_SendMedia => 'Those who have not uploaded any documents',
        self::Have_Children_Over22 => 'They have children over 22 years old',
        self::Need_Confirm_By_User => 'Documents need to be approved by the user',
    ];


    const REGIONAL_It_is_regional = "It is regional";
    const REGIONAL_It_is_not_regional = "It is not regional";
    const REGIONAL_Not_defined_yet = "Not defined yet";
    const REGIONALS = [
        self::REGIONAL_Not_defined_yet,
        self::REGIONAL_It_is_regional,
        self::REGIONAL_It_is_not_regional,
    ];


    const ApplyCaseNumberArray = [
        1 => 'first',
        2 => 'second',
        3 => 'third',
        4 => 'fourth',
        5 => 'fifth',
        6 => 'sixth',
        7 => 'seventh',
        8 => 'eighth',
        9 => 'ninth',
        10 => 'tenth',
        11 => 'eleventh',
        12 => 'twelfth',
        13 => 'thirteenth',
        14 => 'fourteenth',
        15 => 'fifteenth',
    ];


    const IS_ACTIVE_TRUE = 1;
    const IS_ACTIVE_FALSE = 0;
    const IS_ACTIVE = [
        self::IS_ACTIVE_TRUE,
        self::IS_ACTIVE_FALSE,
    ];
    const IS_ACTIVE_KEY_VALUE = [
        self::IS_ACTIVE_TRUE => 'Active',
        self::IS_ACTIVE_FALSE => 'De-Active',
    ];

}

