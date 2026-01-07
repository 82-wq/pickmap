<?php

namespace App\Constants;

class TicketConstant
{
//    const Status_Processing      = 'processing';
    const Status_Waiting      = 'waiting';
    const Status_Answered     = 'answered';
    const Status_Closed    = 'closed';

    const Status              = [
        self::Status_Waiting,
//        self::Status_Processing,
        self::Status_Answered,
        self::Status_Closed,
    ];
    const StatusKeyValue              = [
        self::Status_Waiting => 'در انتظار پاسخ ویزاپیک',
        self::Status_Answered => 'در انتظار پاسخ کلاینت',
        self::Status_Closed => 'بسته شد',
    ];


    const Department_Executive = 'executive';
    const Department_Financial = 'financial';
    const Department_Technical = 'technical';
    const Department_Operator = 'operator';

    //فنی و پشتیبانی
    const Department_Technical_and_support = 'technical_and_support';
    //const Department_msa_academy_with_languages = 'msa_academy_with_languages';

    const Department_msa = 'msa';
    const Department_languages_academy = 'languages_academy';


    const Departments = [
        self::Department_Executive,
        self::Department_Financial,
        //self::Department_msa_academy_with_languages,
        self::Department_msa,
        self::Department_languages_academy,
        self::Department_Technical_and_support,
    ];


    const Priority_Low = 'low';
    const Priority_Medium = 'medium';
    const Priority_High = 'high';
    const Priorities = [
        self::Priority_Low,
        self::Priority_Medium,
        self::Priority_High,
    ];


    const TicketMessageRole_Client = 'client';
    const TicketMessageRole_Support = 'support';
    const TicketMessageRole = [
        self::TicketMessageRole_Client,
        self::TicketMessageRole_Support,
    ];

    const TicketMessageType_Text = 'text';
    const TicketMessageFileType_Image = 'image';
    const TicketMessageFileType_PDF = 'pdf';
    const TicketMessageFileType_Doc = 'doc';
    const TicketMessageFileType_Video = 'video';
    const TicketMessageFileType_Audio = 'audio';

    const TicketMessageFileTypes = [
        self::TicketMessageFileType_Image,
        self::TicketMessageFileType_PDF,
        self::TicketMessageFileType_Doc,
        self::TicketMessageFileType_Video,
        self::TicketMessageFileType_Audio,
    ];
}

