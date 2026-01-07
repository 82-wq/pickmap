<?php

use App\Http\Controllers\Api\Panel\V3\ActionPlanSettingController;
use Illuminate\Support\Facades\Route;


$api_namespace = 'App\Http\Controllers\Api';

Route::group(['namespace' => $api_namespace], function () {
    Route::group(['namespace' => 'Panel', 'prefix' => 'panel', 'middleware' => ['ApiLocalization','setLastActivity']], function () {
        Route::group(['prefix' => 'v3', 'namespace' => 'V3'], function () {
            Route::apiResource('action-plans', 'ActionPlanController');
            Route::apiResource('action-plans-comment', 'ActionPlanCommentController');
            Route::group(['prefix' => 'action-plans-setting'], function () {
                Route::post('destroy-file', [ActionPlanSettingController::class, 'destroyFile']);
                Route::post('update-completed', [ActionPlanSettingController::class, 'updateCompleted']);
                Route::post('update-notification', 'ActionPlanSettingController@updateNotification');
                Route::get('get-toolbar-notifications', 'ActionPlanSettingController@getToolbarNotifications');
            });

            Route::apiResource('main', 'MainController');
            Route::apiResource('countries', 'CountryController');
            Route::apiResource('states', 'StateController');
            Route::apiResource('cities', 'CityController');
            Route::apiResource('dashboard', 'DashboardController');


            Route::apiResource('user-information', 'UserInformationController');
            Route::apiResource('users', 'UserController');

            Route::get('/users-operator-list', 'UserController@operatorlist');

            Route::apiResource('users.old-passport', 'UserOldPassportController');
            Route::apiResource('users.identity-information', 'UserIdentifyInformationController');
            Route::apiResource('users.birth-certificate-change', 'UserBirthCertificateChangeController');
            Route::apiResource('users.addresses', 'UserAddressController');
            Route::apiResource('users.citizenship', 'UserCitizenshipController');
            Route::apiResource('users.permanent-residency', 'UserPermanentResidencyController');
            Route::apiResource('users.assessments-made', 'UserAssessmentsMadeController');
            Route::apiResource('users.language-certificates', 'UserLanguageCertificateController');
            Route::apiResource('users.educations', 'UserEducationsController');
            Route::apiResource('users.visa-history', 'UserVisaHistoryController');
            Route::apiResource('users.trip-history', 'UserTripHistoryController');
            Route::apiResource('users.work-experience', 'UserWorkExperienceController');
            Route::apiResource('users.final-work-experience', 'UserFinalWorkExperienceController');


            Route::apiResource('sponsor-info', 'SponsorInfoController');
            Route::apiResource('descriptions', 'DescriptionController');
            Route::apiResource('applies', 'ApplyController');
            Route::apiResource('contract-information', 'ContractInformationController');
            Route::apiResource('contract-packages', 'ContractPackageController');
            Route::apiResource('eoi', 'EOIController');
            Route::post('eoi-get-job-code', [\App\Http\Controllers\Api\Panel\V3\EOIController::class,'filterJobCodeByUserInEOI']);
            Route::apiResource('eoi-logs', 'EOILogController');

            Route::apiResource('user-applies', 'UserApplyController');
            Route::apiResource('visa-labels', 'VisaLabelsController');

            Route::apiResource('conversations', 'ConversationController');

            Route::apiResource('tickets', 'TicketController');
            Route::apiResource('ticket-messages', 'TicketMessageController');
            Route::apiResource('ticket-messages-file-note', 'TicketMessageFileNote');
            Route::apiResource('ticket-assign', 'TicketAssignController');
            Route::apiResource('ticket-admin-note', 'TicketAdminNoteController');
            Route::apiResource('ticket-template', 'TicketTemplateController');
            Route::apiResource('invitations', 'InvitationsController');
            Route::apiResource('apply-assessment', 'ApplyAssessmentController');
            Route::apiResource('apply-assessment-workexp-score', 'ApplyAssessmentWorkExperienceScoreController');
            Route::apiResource('study-visa-grant', 'StudyVisaGrantController');
            Route::apiResource('push-notification', 'PushNotificationController');
            Route::apiResource('user-notifications', 'UserNotificationController');
            Route::apiResource('installments', 'InstallmentController');
            Route::apiResource('installment-deposit-to-bank', 'InstallmentDepositToBankController');
            Route::apiResource('installment-bank-cheque', 'InstallmentBankChequeController');
            Route::apiResource('installment-cash', 'InstallmentCashController');
            Route::apiResource('structure', 'StructureController');
            Route::apiResource('structure-labels', 'StructureLabelsController');
            Route::apiResource('installments-labels', 'StructureLabelsController');

            Route::apiResource('user-survey', 'UserSurveyController');


            Route::apiResource('survey', 'SurveyController');
            Route::apiResource('survey-questions', 'SurveyQuestionController');
            Route::apiResource('survey-questions-items', 'SurveyQuestionItemController');
            Route::post('survey-questions-sortable', 'SurveyQuestionController@sortable');

            Route::apiResource('apply-survey-report', 'ApplySurveyReportController');
            Route::post('apply-survey-report/filter', 'ApplySurveyReportController@filter');
            Route::get('apply-contract-report', 'ApplyContractReportController@index');

            Route::apiResource('admission-follow-up-commission', 'AdmissionFollowUpCommissionController');

            Route::apiResource('events', 'EventController');
            Route::apiResource('currency-prices', 'CurrencyPriceController');
            Route::apiResource('eoi-report', 'EOIReportController');
            Route::apiResource('invitations-report', 'InvitationReportController');
            Route::apiResource('apply-assessments-report', 'ApplyAssessmentReportController');
            Route::apiResource('academic-supervisor-report', 'AcademicSupervisorReportController');
            Route::apiResource('stories', 'StoryController');
            Route::apiResource('compasses', 'CompassController');
            Route::apiResource('success-ways', 'SuccessWayController');
            Route::apiResource('success-ways-steps', 'SuccessWayStepController');
            Route::apiResource('success-ways-steps-roadmap', 'SuccessWayStepRoadMapController');
            Route::apiResource('success-way-categories', 'SuccessWayCategoryController');
            Route::post('success-ways-steps-sortable', [\App\Http\Controllers\Api\Panel\V3\SuccessWayStepController::class,'sortable']);
            Route::post('success-ways-steps-roadmap-sortable', [\App\Http\Controllers\Api\Panel\V3\SuccessWayStepRoadMapController::class,'sortable']);
        });
    });
});
