<?php

namespace App\Constants;

class ScenarioConstant
{
    const ACS_organization = 'ACS organization';
    const EA_organization = 'EA organization';
    const IML_organization = 'IML organization';
    const TRA_organization = 'TRA organization';
    const VETASSESS_organization = 'VETASSESS organization';

    const Appraiser_organization_list = [
        'ACS' => self::ACS_organization,
        'EA' => self::EA_organization,
        'IML' => self::IML_organization,
        'TRA' => self::TRA_organization,
        'VETASSESS' => self::VETASSESS_organization,
    ];


}
