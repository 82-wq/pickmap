<?php

namespace App\Constants;

class InstallmentConstant
{
    const Status_Unpaid            = 'Unpaid';
    const Status_AskingForPayment  = 'AskingForPayment';
    const Status_Pending           = 'Pending';
    const Status_Difficulty_Paying = 'DifficultyPaying';
    const Status_Paid              = 'PaidAndReceipt';
    const Status_Invoice           = 'InvoiceAndReceipt';
    const Status_Borrow            = 'BorrowAndReceipt';
    const Status_Third_Party       = 'PaidThirdParty';


    const Unit_Dollar = 'Dollar';
    const Unit_Rial   = 'Rial';

    const TITLE_First                         = 'First installment';
    const TITLE_Second                        = 'Second installment';
    const TITLE_Third                         = 'Third installment';
    const TITLE_Forth                         = 'Forth installment';
    const TITLE_Fifth                         = 'Fifth installment';
    const TITLE_BP_Accountant_valuer          = 'BP Accountant/valuer';
    const TITLE_Second_BP_Accountant_valuer   = 'Second BP Accountant/valuer';
    const TITLE_Visa_applicant_fee_for_family = 'Visa applicant fee for family';
    const TITLE_State_nomination_fee_ACT      = 'State nomination fee ACT';
    const TITLE_State_nomination_fee_NSW      = 'State nomination fee NSW';
    const TITLE_State_nomination_fee_SA       = 'State nomination fee SA';
    const TITLE_State_nomination_fee_WA       = 'State nomination fee WA';
    const TITLE_State_nomination_fee_VIC      = 'State nomination fee VIC';
    const TITLE_State_nomination_fee_QLD      = 'State nomination fee QLD';
    const TITLE_Other_costs                   = 'Other costs';


    const LABEL_Cash                = 'cash';
    const LABEL_Bank_Transfer       = 'Bank Transfer';
    const LABEL_Multi_step_payment  = 'Multi-step payment';
    const LABEL_Full_settlement     = 'Full settlement';
    const LABEL_Waiting_for_payment = 'Waiting for payment';


    // installment_type
    const Installment_Type_Visapick = 'Visapick';
    const Installment_Type_Borrow = 'borrow';
    const Installment_Type_ThirdParty = 'ThirdParty';
    const Installment_Assessment = 'assessment';
    const Installment_Type = [
        self::Installment_Type_Visapick,
        self::Installment_Type_Borrow,
        self::Installment_Type_ThirdParty,
        self::Installment_Assessment
    ];


    const Labels = [
        self::LABEL_Cash,
        self::LABEL_Bank_Transfer,
        self::LABEL_Multi_step_payment,
        self::LABEL_Full_settlement,
        self::LABEL_Waiting_for_payment,
    ];

    const Status = [
        self::Status_Unpaid,
        self::Status_AskingForPayment,
        self::Status_Difficulty_Paying,
        self::Status_Paid,
        self::Status_Invoice,
        self::Status_Borrow,
    ];

    const FilterStatus = [
        self::Status_Unpaid,
        self::Status_AskingForPayment,
        self::Status_Difficulty_Paying,
        self::Status_Pending,
        self::Status_Paid,
        self::Status_Invoice,
        self::Status_Borrow,
    ];

    const INSTALMENT_STATUSES = [
        self::Status_Unpaid,
        self::Status_AskingForPayment,
        self::Status_Difficulty_Paying,
        self::Status_Paid,
        self::Status_Invoice,
    ];
    const BORROW_STATUSES     = [
        self::Status_Unpaid,
        self::Status_AskingForPayment,
        self::Status_Difficulty_Paying,
        self::Status_Paid,
        self::Status_Borrow,
    ];

    const THIRD_PARTY_STATUSES = [
        self::Status_Unpaid,
        self::Status_AskingForPayment,
        self::Status_Difficulty_Paying,
        self::Status_Paid,
        self::Status_Third_Party,
    ];


    const Units = [
        self::Unit_Dollar,
        self::Unit_Rial,
    ];

    const Title = [
        self::TITLE_First,
        self::TITLE_Second,
        self::TITLE_Third,
        self::TITLE_Forth,
        self::TITLE_Fifth,
        self::TITLE_BP_Accountant_valuer,
        self::TITLE_Second_BP_Accountant_valuer,
        self::TITLE_Visa_applicant_fee_for_family,
        self::TITLE_State_nomination_fee_ACT,
        self::TITLE_State_nomination_fee_NSW,
        self::TITLE_State_nomination_fee_SA,
        self::TITLE_State_nomination_fee_WA,
        self::TITLE_State_nomination_fee_VIC,
        self::TITLE_State_nomination_fee_QLD,
        self::TITLE_Other_costs,
    ];


    const InstallmentChequesStatus_CHEQUE_PASSED = "check_passed";
    const InstallmentChequesStatus_CHEQUE_RECEIVED = "check_received"; // چک دریافت شد
    const InstallmentChequesStatus_CHEQUE_RETURNED = "check_returned";
    const InstallmentChequesStatus_CHEQUE_BOUNCED = "check_bounced";

    const InstallmentChequesStatus = [
      self::InstallmentChequesStatus_CHEQUE_RECEIVED,
      self::InstallmentChequesStatus_CHEQUE_PASSED,
      self::InstallmentChequesStatus_CHEQUE_RETURNED,
      self::InstallmentChequesStatus_CHEQUE_BOUNCED,
    ];


    const InstallmentCashUnit = ['RIAL', 'AUD', 'USD', 'CAD', 'EUR','Pound','Franc', 'Other Currency'];
}

