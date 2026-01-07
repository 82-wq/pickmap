<?php

namespace App\Constants;

class TableConstant
{
    const TABLE_ACTIVITY_LOG  = 'activity_log';
    const TABLE_ADDRESSES     = 'addresses';
    const TABLE_APPLIES       = 'applies';
    const TABLE_APPLY_LINEUP  = 'apply_lineup';
    const TABLE_BELLS         = 'bells';
    const TABLE_CALLS         = 'calls';
    const TABLE_CATEGORIES    = 'categories';
    const TABLE_CHATS         = 'chats';
    const TABLE_CONTACT_US    = 'contactus';
    const TABLE_COUNTRIES     = 'countries';
    const TABLE_DOCUMENTS     = 'documents';
    const TABLE_EVENTS        = 'events';
    const TABLE_FILENOTES     = 'filenotes';
    const TABLE_INSTALLMENTS  = 'installments';
    const TABLE_INTRODUCTIONS = 'introductions';
    const TABLE_ITEMS         = 'items';
    const TABLE_LABELS        = 'labels';
    const TABLE_LINEUPS       = 'lineups';
    const TABLE_MEDIAS        = 'medias';
    const TABLE_MOTIVATIONAL  = 'motivational';
    const TABLE_NOTEBOOKS     = 'notebooks';
    const TABLE_NOTES         = 'notes';
    const TABLE_RESERVATIONS  = 'reservations';
    const TABLE_SERVICES      = 'services';
    const TABLE_STATES        = 'states';
    const TABLE_STEPS         = 'steps';
    const TABLE_USERS         = 'users';
    const TABLE_USER_ITEM     = 'user_item';
    const TABLE_USER_STEP     = 'user_step';
    const TABLE_VISAS         = 'visas';
    const TABLE_VISAS_LINEUP  = 'visa_lineup';

    const TABLES              = [
        self::TABLE_DOCUMENTS,
        self::TABLE_INSTALLMENTS,
        self::TABLE_LINEUPS,
    ];


}