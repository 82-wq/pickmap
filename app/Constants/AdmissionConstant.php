<?php

namespace App\Constants;

class AdmissionConstant
{
    const AdmissionTypes = [
        'Associate Degree',
        'Bachelor Degree',
        'Certificate Degree',
        'Certificate III',
        'Certificate IV',
        'Diploma Degree',
        'ELICOS',
        'Graduate Certificate',
        'Graduate Diploma',
        'Master Degree',
        'PhD',
        'Post Baccalaureate Diploma',
        'Primary (Year 1-6)',
        'Secondary (Year 7-12)',
        'Foundation Year'
    ];

    const SUB_AGENT = [
        'SmartApply',
        'MAVA',
    ];

    const AGENT = [
        'Aria',
        'IGEC',
        'IDP',
        'MAVA',
        'KNS',
        'National Foundation',
        'VisaPick',
        'Self Applied',
        'AM Naraghi',
        'Mahi Services',
    ];


    const  Affer_Status = [
        'offer_not_received', //آفر دریافت نشد
        'offer_received', //آفر دریافت شد
        'Send to Agent', //ارسال به ایجنت
        'submitted', //اپلای انجام شد
        'acceptance_changes_at_the_clients_request', // تغییر پذیرش به درخواست کلاینت
        'change_of_admission_due_to_incorrect_selection', //تغییر پذیرش به علت انتخاب نادرست
        'in_processing', //در حال پردازش
        'Deferred', //دیفر شد
        'receive COE', //COE دریافت شد
        'not receive COE', //COE دریافت نشد
        'Canceled COE', //COE کنسل شد
        'GTE_rejected', // GTE رد شد

        'failure_to_accept_university', //عدم پذیرش دانشگاه
        'Visa granted', //ویزا دریافت شد
        'Visa refused', //ویزا ریجکت شد
        'visa lodge', //ویزا لاج شد
        'not_in_process', //هنوز اقدام نشده
    ];


     const  Affer_Status_Filter_Visa_Grant = [
        'offer_received', //آفر دریافت شد
        'receive COE', //COE دریافت شد
        'Visa granted', //ویزا دریافت شد
        'visa lodge', //ویزا لاج شد
    ];


    const commission_status = [
        'single step', 'multi-step'
    ];

    const followup_status = [
        'Awaiting action', //منتظر اقدام
        'Start correspondence', //شروع به مکاتبه
        'Send an invoice', //ارسال اینویس
        'Invoice confirmation', //تایید اینویس
        'Receive commission', //دریافت کامیشن
        'No commission', //بدون کامیشن
        'Student withdrawal', //انصراف دانشجو
        'Comment institute', //کامنت موسسه
    ];
    const FOLLOW_UP_STATUS_FOLLOWED_UP = 'followed_up';
    const FOLLOW_UP_STATUS_NOT_TRACKED = 'not_tracked';
    const follow_up_status = [
        self::FOLLOW_UP_STATUS_FOLLOWED_UP,
        self::FOLLOW_UP_STATUS_NOT_TRACKED,
    ];


}

