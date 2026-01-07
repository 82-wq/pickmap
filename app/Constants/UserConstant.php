<?php

namespace App\Constants;

class UserConstant
{
    const TYPE_PRE_REGISTER = 'pre-registration';
    const TYPE_USER = 'user';
    const TYPE_CLIENT = 'client';
    const TYPE_ADMINISTRATOR = 'administrator';
    const TYPE_OWNER = 'owner';

    const TYPES = [
      self::TYPE_PRE_REGISTER,
      self::TYPE_USER,
      self::TYPE_CLIENT,
      self::TYPE_ADMINISTRATOR,
      self::TYPE_OWNER,
    ];

    const TYPES_KEY_VALUE = [
      self::TYPE_PRE_REGISTER => 'pre-registration',
      self::TYPE_CLIENT => 'client',
      self::TYPE_ADMINISTRATOR => 'administrator',
      self::TYPE_OWNER => 'owner',
    ];

    const RegisterFromPanel='panel';
    const RegisterFromApplication='application';
    const RegisterFromValue = [
      self::RegisterFromPanel => 'panel',
      self::RegisterFromApplication => 'application',
    ];

    const STATUS_CLIENTS   = 'clients';
    const STATUS_OPERATORS = 'operators';


    const STATUS_ACTIVE  = 'active';
    const STATUS_SUSPEND = 'suspend';
    const STATUS_FAKE    = 'fake';
    const STATUS_PENDING = 'pending';


    const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_SUSPEND,
    ];

    const RESIDENCE_STATUS_OFFSHORE  = 'offshore';
    const RESIDENCE_STATUS_ONSHORE  = 'onshore';
    const RESIDENCE_STATUS = [
        self::RESIDENCE_STATUS_OFFSHORE,
        self::RESIDENCE_STATUS_ONSHORE,
    ];

    const GUARDS = [
        self::STATUS_OPERATORS,
        self::STATUS_CLIENTS,
    ];


    const MALE   = 'male';
    const FEMALE = 'female';

    const GENDERS = [
        self::MALE,
        self::FEMALE
    ];


    const WithOut_Family    = 'family';
    const WithOut_Gender    = 'gender';
    const WithOut_BirthDate = 'birthdate';

    const WithOut = [
        self::WithOut_Family    => 'Those for whom no family is registered',
        self::WithOut_Gender    => 'Those whose gender is not entered',
        self::WithOut_BirthDate => 'Those whose date of birth is not entered',
    ];


    const GENDER_FOR_VALIDATION = 'in:' . self::MALE . ',' . self::FEMALE;

    // status of resume: educations, work experiences, language certificates
    const NOT_SEND  = 'not_send';
    const PENDING   = 'pending';
    const ACCEPTED  = 'accepted';
    const MORE_DOCS = 'more_docs';
    const REJECTED  = 'rejected';

    const STATUS_OF_RESUME = [
        self::PENDING,
        self::ACCEPTED,
        self::MORE_DOCS,
        self::REJECTED
    ];

    const STATUS_OF_RESUME_FOR_VALIDATION = 'in:' . self::PENDING . ',' . self::ACCEPTED . ',' . self::MORE_DOCS . ',' . self::REJECTED;
    // end of status of resume


    // status of auth status
    const STATUS_AUTH_PENDING  = 'pending';
    const STATUS_AUTH_ACCEPTED = 'accepted';
    const STATUS_AUTH_REJECTED = 'rejected';

    const STATUS_OF_AUTH = [
        self::STATUS_AUTH_PENDING,
        self::STATUS_AUTH_ACCEPTED,
        self::STATUS_AUTH_REJECTED
    ];

    const STATUS_OF_AUTH_FOR_VALIDATION = 'in:' . self::STATUS_AUTH_PENDING . ',' . self::STATUS_AUTH_ACCEPTED . ',' . self::STATUS_AUTH_REJECTED;


    const RELATION_STATE_SINGLE          = 'single';
    const RELATION_STATE_MARRIED         = 'married';
    const RELATION_STATE_PARTNER         = 'partner';
    const RELATION_STATE_DIVORCE         = 'divorce';
    const RELATION_STATE_DECEASED_SPOUSE = 'deceased_spouse';

    const RELATION_STATES_KEY = [
        self::RELATION_STATE_SINGLE,
        self::RELATION_STATE_MARRIED,
        self::RELATION_STATE_PARTNER,
        self::RELATION_STATE_DIVORCE,
        self::RELATION_STATE_DECEASED_SPOUSE,
    ];

    const RELATION_STATES = [
        self::RELATION_STATE_SINGLE          => 'relation_state_single',
        self::RELATION_STATE_MARRIED         => 'relation_state_married',
        self::RELATION_STATE_PARTNER         => 'relation_state_partner',
        self::RELATION_STATE_DIVORCE         => 'relation_state_divorce',
        self::RELATION_STATE_DECEASED_SPOUSE => 'relation_state_deceased_spouse',
    ];


    const RELATION_STATE_FOR_VALIDATION = 'in:' . self::RELATION_STATE_SINGLE . ',' . self::RELATION_STATE_MARRIED . ',' . self::RELATION_STATE_PARTNER. ',' . self::RELATION_STATE_DIVORCE. ',' . self::RELATION_STATE_DECEASED_SPOUSE;

    static function getRelationStates(): array
    {
        return array_filter(array_map(function ($key, $labelKey) {
            self::getItem($key, $labelKey);
        }, array_keys(self::RELATION_STATES), self::RELATION_STATES));
    }

    static function getItem($key, $label_key = null): ?array
    {
        if (empty($key))
            return null;
        return [
            'key'   => $key,
            'label' => __($label_key ?? $key)
        ];
    }
}

