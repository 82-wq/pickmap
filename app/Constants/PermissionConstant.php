<?php

namespace App\Constants;
class PermissionConstant
{
    const GUARD_WEB = 'web';
    const GUARD_API = 'api';
    const GUARDS    = [
        self::GUARD_WEB,
        self::GUARD_API,
    ];

    const ROLES_INDEX   = 'index';
    const ROLES_SHOW    = 'show';
    const ROLES_CREATE  = 'create';
    const ROLES_EDIT    = 'edit';
    const ROLES_DESTROY = 'destroy';
    const ROLES_REPORT  = 'report';

    const ROLES = [
        self::ROLES_INDEX,
        self::ROLES_SHOW,
        self::ROLES_CREATE,
        self::ROLES_EDIT,
        self::ROLES_DESTROY,
        self::ROLES_REPORT,
    ];


    const ROUTE_dashboard       = 'dashboard';
    const ROUTE_filemanager     = 'filemanager';
    const ROUTE_addresses       = 'addresses';
    const ROUTE_countries       = 'countries';
    const ROUTE_states          = 'states';
    const ROUTE_roles           = 'roles';
    const ROUTE_users           = 'users';
    const ROUTE_notes           = 'notes';
    const ROUTE_filenotes       = 'filenotes';
    const ROUTE_invitations    = 'invitations';
    const ROUTE_institutes    = 'institutes';
    const ROUTE_EOI             = 'eoi';
    const ROUTE_ADMISSION_REPORT = 'admission-report';
    const ROUTE_items           = 'items';
    const ROUTE_visas           = 'visas';
    const ROUTE_services        = 'services';
    const ROUTE_applies         = 'applies';
    const ROUTE_applylineups    = 'applylineups';
    const ROUTE_steps           = 'steps';
    const ROUTE_labels          = 'labels';
    const ROUTE_bells          = 'bells';
    const ROUTE_chats           = 'chats';
    const ROUTE_countactus      = 'countactus';
    const ROUTE_events          = 'events';
    const ROUTE_calls           = 'calls';
    const ROUTE_useritems       = 'useritems';
    const ROUTE_reservations    = 'reservations';
    const ROUTE_installments    = 'installments';
    const ROUTE_installmentlogs = 'installmentlogs';
    const ROUTE_motivational    = 'motivational';
    const ROUTE_trello          = 'trello';
    const ROUTE_medias          = 'medias';
    const ROUTE_introductions   = 'introductions';
    const ROUTE_accounting      = 'accounting';
    const ROUTE_executive       = 'executive';
    const ROUTE_evaluatorfee    = 'evaluatorfee';
    const ROUTE_evaluatorfeelogs    = 'evaluatorfeelogs';
    const ROUTE_groups    = 'groups';
    const ROUTE_userstructure    = 'userstructure';
    const ROUTE_lineupreport   = 'lineupreport';
    const ROUTE_applyreport   = 'applyreport';
    const ROUTE_groupservicesassignment   = 'groupservicesassignment';
    const ROUTE_templates   = 'templates';
    const ROUTE_template   = 'template';
    const ROUTE_missions   = 'missions';
    const ROUTE_forms   = 'forms';
    const ROUTE_actionplan   = 'action_plan';
    const ROUTE_contract_package   = 'contract_package';
    const ROUTE_user_alert   = 'user_alert';
    const ROUTE_critics_and_suggestions   = 'critics-and-suggestions';

    const ROUTE_operator_skill_report = 'operator-skill-report';
    const ROUTE_apply_label_report = 'apply-label-report';
    const ROUTE_operator_student_report = 'operator-student-report';
    const ROUTE_final_work_experience_report = 'final-work-experience-report';
    const ROUTE_apply_label_changes_report = 'apply-label-changes-report';
    const ROUTE_admission = 'admission';
    const ROUTE_assessments_made_report = 'assessments-made-report';
    const ROUTE_field_selection_report = 'field-selection-report';

    const ROUTE_documents = 'documents';
    const ROUTE_certificate = 'certificate';
    const ROUTE_matris_kambera = 'matris-kambera';
    const ROUTE_trips_history = 'trips_history';
    const ROUTE_users_v2 = 'users-v2';
    const ROUTE_tickets = 'tickets';
    const ROUTE_ticket_message = 'ticket-messages';
    const ROUTE_ticket_assign = 'ticket-assign';
    const ROUTE_ticket_admin_note = 'ticket-admin-note';
    const ROUTE_apply_assessment = 'apply-assessment';
    const ROUTE_study_visa_grant = 'study-visa-grant';
    const ROUTE_user_notifications = 'user-notifications';
    const ROUTE_ticket_template = 'ticket-template';
    const ROUTE_installments_v2 = 'installments-v2';
    const ROUTE_installments_reports = 'installments-reports';
    const ROUTE_structure_labels = 'structure-labels';
    const ROUTE_structures = 'structures';
    const ROUTE_descriptions = 'descriptions';
    const ROUTE_VisaHistory = 'visa-history';
    const ROUTE_TripHistory = 'trip-histories';
    const ROUTE_TicketsGeneral = 'tickets-general';
    const ROUTE_currency_prices = 'currency-prices';
    const ROUTE_eoi_report = 'eoi-report';
    const ROUTE_apply_assessments_report = 'apply-assessments-report';
    const ROUTE_invitations_report = 'invitations-report';
    const ROUTE_student_visa_supervisor_report = 'student-visa-supervisor-report';

    const ROUTE_expired_visa_188_report = 'expired-visa-188-report';
    const ROUTE_going_to_year_1_business_report = 'going-to-year-1-business-report';
    const ROUTE_going_to_year_2_business_report = 'going-to-year-2-business-report';
    const ROUTE_expired_visa_extension_report = 'expired-visa-extension-report';
    const ROUTE_declaring_entry_into_state_report = 'declaring-entry-into-state-report';
    const ROUTE_business_information_report = 'business-information-report';

    const webPermissions = [
        self::ROUTE_dashboard,
        self::ROUTE_templates,
        self::ROUTE_template,
        self::ROUTE_filemanager,
        self::ROUTE_addresses,
        self::ROUTE_countries,
        self::ROUTE_states,
        self::ROUTE_roles,
        self::ROUTE_users,
        self::ROUTE_notes,
        self::ROUTE_filenotes,
        self::ROUTE_invitations,
        self::ROUTE_institutes,
        self::ROUTE_EOI,
        self::ROUTE_ADMISSION_REPORT,
        self::ROUTE_items,
        self::ROUTE_visas,
        self::ROUTE_services,
        self::ROUTE_applies,
        self::ROUTE_applylineups,
        self::ROUTE_steps,
        self::ROUTE_labels,
        self::ROUTE_bells,
        self::ROUTE_chats,
        self::ROUTE_countactus,
        self::ROUTE_events,
        self::ROUTE_calls,
        self::ROUTE_useritems,
        self::ROUTE_reservations,
        self::ROUTE_installments,
        self::ROUTE_installmentlogs,
        self::ROUTE_motivational,
        self::ROUTE_trello,
        self::ROUTE_medias,
        self::ROUTE_introductions,
        self::ROUTE_accounting,
        self::ROUTE_executive,
        self::ROUTE_evaluatorfee,
        self::ROUTE_evaluatorfeelogs,
        self::ROUTE_groups,
        self::ROUTE_userstructure,
        self::ROUTE_lineupreport,
        self::ROUTE_groupservicesassignment,
        self::ROUTE_missions,
        self::ROUTE_forms,
        self::ROUTE_actionplan,
        self::ROUTE_contract_package,
        self::ROUTE_user_alert,
        self::ROUTE_critics_and_suggestions,
        self::ROUTE_applyreport,
        self::ROUTE_operator_skill_report,
        self::ROUTE_operator_student_report,
        self::ROUTE_final_work_experience_report,
        self::ROUTE_apply_label_changes_report,
        self::ROUTE_admission,
        self::ROUTE_assessments_made_report,
        self::ROUTE_apply_label_report,
        self::ROUTE_documents,
        self::ROUTE_field_selection_report,
        self::ROUTE_certificate,
        self::ROUTE_matris_kambera,
        self::ROUTE_trips_history,
        self::ROUTE_users_v2,
        self::ROUTE_tickets,
        self::ROUTE_ticket_message,
        self::ROUTE_ticket_admin_note,
        self::ROUTE_apply_assessment,
        self::ROUTE_study_visa_grant,
        self::ROUTE_ticket_assign,
        self::ROUTE_user_notifications,
        self::ROUTE_ticket_template,
        self::ROUTE_installments_v2,
        self::ROUTE_structure_labels,
        self::ROUTE_structures,
        self::ROUTE_descriptions,
        self::ROUTE_VisaHistory,
        self::ROUTE_TripHistory,
        self::ROUTE_installments_reports,
        self::ROUTE_TicketsGeneral,
        self::ROUTE_currency_prices,
        self::ROUTE_eoi_report,
        self::ROUTE_apply_assessments_report,
        self::ROUTE_invitations_report,
        self::ROUTE_student_visa_supervisor_report,
        self::ROUTE_expired_visa_188_report,
        self::ROUTE_going_to_year_1_business_report,
        self::ROUTE_going_to_year_2_business_report,
        self::ROUTE_expired_visa_extension_report,
        self::ROUTE_declaring_entry_into_state_report,
        self::ROUTE_business_information_report,
    ];

    const apiPermissions = [];
    const otherPermissions = [];



    const WebPanelAPIPermissions = [

    ];

}
