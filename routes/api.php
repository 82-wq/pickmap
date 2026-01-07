<?php

use App\Http\Controllers\Api\MicroService\ConvertDateController;
use App\Http\Controllers\Api\MicroService\CountriesController;
use App\Http\Controllers\Api\MicroService\LanguagesController;
use App\Http\Controllers\Api\MicroService\TranslateController;
use App\Http\Controllers\Panel\InstagramController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
require __DIR__ . '/api_panel_v3.php';
require __DIR__ . '/api_didar.php';
require __DIR__ . '/api_gravity_form.php';

$api_namespace = 'App\Http\Controllers\Api';

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/v3/user/auto-login', [\App\Http\Controllers\Api\Application\V3\Auth\AutoAuthenticatedController::class,'store']);
Route::group(['namespace' => $api_namespace], function () {


    Route::group(['namespace' => 'Application'], function () {

        Route::group([
            'prefix'     => 'v3',
            'namespace'  => 'V3',
            'middleware' => ['ApiLocalization', 'ApiAddParam']
        ], function () {

            Route::apiResource('consult-requests',"ConsultRequestController");

            Route::apiResource('dashboard',"DashboardController");

            Route::apiResource('tickets',"TicketController");
            Route::apiResource('tickets-messages',"TicketMessageController");
            Route::get('user/residence-status','UserController@getResidenceStatus');
            Route::post('user/residence-status','UserController@setResidenceStatus');
            Route::apiResource('dependent','DependentsController');
            Route::apiResource('dependent-citizenship','DependentCitizenshipController');
            Route::apiResource('dependent-certificate-changes','DependentCertificateChangesController');

            Route::apiResource('critics-and-suggestions','CriticsAndSuggestionsController');

            Route::apiResource('main', 'MainController');
            Route::get('app-information', 'MainController@appInformation');

            Route::get('faq', 'FAQController@index');
            Route::get('faq-en', 'FAQController@index_en');

            Route::get('areas', 'MainController@Areas');

            Route::apiResource('country', 'CountryController')->shallow();

            Route::apiResource('country.state', 'StateController')->shallow();

            Route::apiResource('country.state.city', 'CityController')->shallow();

            Route::get('google-calendar/get-events', 'GoogleCalendarController@getEvents');
            Route::get('instagram-feed/get-post', 'InstagramController@getPost');
            Route::get('questions', 'QuestionController@index');

            Route::apiResource('note', 'NoteController');

            Route::apiResource('contactus', 'ContactusController');

            Route::apiResource('address', 'AddressController');

            Route::apiResource('installment', 'InstallmentController');

            Route::apiResource('apply', 'ApplyController');
            Route::apiResource('apply-summery', 'ApplySummeryController');

            Route::apiResource('reservation', 'ReservationController');

            Route::apiResource('document', 'DocumentController');

            Route::apiResource('structure', 'StructureController');

            //for new list when parent id = 0
            Route::apiResource('structure-v2', 'StructureV2Controller');

            Route::apiResource('introduction', 'IntroductionController');

            Route::apiResource('bell', 'BellController');

            Route::apiResource('chat', 'ChatController');
            Route::apiResource('events', 'EventController');
            Route::apiResource('stories', 'StoryController');
            Route::apiResource('compasses', 'CompassController');

//            Route::group(['prefix' => 'event/'], function () {
//                Route::get('list', 'EventController@list');
//            });



            Route::apiResource('introduction_reward', 'IntroductionRewardController');
            Route::apiResource('family_join_request', 'FamilyJoinRequestController');
            Route::apiResource('educations', 'EducationController');
            Route::apiResource('work-experiences', 'WorkExperienceController');
            Route::apiResource('certificates', 'CertificateController');
            Route::apiResource('certificates-media', 'CertificateMediaController');
            Route::apiResource('user-changes', 'UserChangeController');
            Route::apiResource('australian-families', 'AustralianFamilyController');
            Route::apiResource('language-certificates', 'LanguageCertificateController');
            Route::apiResource('user-medias', 'UserMediaController');
            Route::apiResource('user-visa-histories', 'UserVisaHistoryController');
            Route::apiResource('user-trip-histories', 'UserTripsHistoryController');
            Route::apiResource('user-assessments', 'UserAssessmentController');
            Route::apiResource('gaps', 'GapController');
            Route::apiResource('user-militaries', 'UserMilitaryController');
            Route::apiResource('citizenship','CitizenshipOrPrController');

            Route::apiResource('survey','SurveyController');
            Route::apiResource('user-current-location','UserCurrentLocationController');
            Route::apiResource('visas','VisasController');
            Route::apiResource('eoi','EoiController');
            Route::apiResource('admission','AdmissionController');
            Route::apiResource('apply-assessments','ApplyAssessmentsController');
            Route::apiResource('invitations','InvitationController');
            Route::apiResource('user-success-ways','UserSuccessWayController');
            Route::apiResource('user-success-way-step','UserSuccessWayStepController');

            Route::group(['prefix' => 'user/'], function () {

                Route::post('logout', 'UserController@logout');
                Route::post('update', 'UserController@update');
                Route::post('login', 'UserController@login');
                Route::post('avatar', 'UserController@updateAvatar');

//                Route::post('register', 'UserController@register');
                Route::get('badge', 'UserController@badge');
                Route::get('badge-v2', 'BadgeController@index');
                Route::get('info', 'UserController@info');
                Route::get('notify', 'UserController@notify');
                Route::get('family', 'UserController@family');
                Route::get('family-list', 'UserController@familyList');
            });

            Route::group(['prefix' => 'user/','namespace' => 'Auth'], function () {
                Route::post('pre-register', 'PreRegisterController@preRegister');
                Route::post('register', 'RegisterController@register');
                Route::post('sms-verification', 'AuthenticatedSMSVerificationController@store');

                Route::post('email-verification', 'VerifyEmailController@store');
                Route::post('forget-password', 'ForgetPasswordController@store');
                Route::post('reset-password', 'ResetPasswordController@store');

            });


        });
    });


    Route::group(['namespace' => 'Panel', 'prefix' => 'panel', 'middleware' => ['ApiLocalization']], function () {

        Route::group(['prefix' => 'v1', 'namespace' => 'V1'], function () {

            Route::group(['prefix' => 'auth/'], function () {
                Route::post('login', 'AuthController@login');
                Route::post('logout', 'AuthController@logout');
                Route::post('update', 'AuthController@update');
                Route::get('info', 'AuthController@info');
            });

            Route::get('description/find','DescriptionsController@find')->name('description.find');
            Route::post('description','DescriptionsController@store')->name('description.store');
            Route::get('main/list', 'MainController@main');
            Route::get('user/permissions', 'UserController@permissions');
            Route::post('user/{user}/work-experiences/copy-for-scenario', 'WorkExperienceController@copyForScenario');
            Route::post('user/{user}/work-experiences/move-to-final-work-experience', 'WorkExperienceController@MoveToFinalWorkExperience');
            Route::get('user/operator-list', 'UserController@operatorlist');
            Route::get('user/{user}/form-80','UserController@formEighty')->name('form.eighty');
            Route::get('user/{user}/form-eighty','FormEightyController@index');

            Route::apiResource('user.citizenship','CitizenshipOrPrController');
            Route::apiResource('categories', 'CategoryController');
            Route::apiResource('documents', 'DocumentController');
            Route::apiResource('addresses', 'AddressController');
            Route::apiResource('country', 'CountryController');
            Route::apiResource('country.state', 'StateController');
            Route::apiResource('state.city', 'CityController');
            Route::apiResource('introduction_reward', 'IntroductionRewardController');
            Route::apiResource('user', 'UserController');
            Route::apiResource('user.family', 'FamilyController');
            Route::apiResource('user.educations', 'EducationController');
            Route::apiResource('user.language-certificates', 'LanguageCertificateController');
            Route::apiResource('user.work-experiences', 'WorkExperienceController');
            Route::apiResource('user.certificate', 'CertificateController');
            Route::apiResource('user.certificate-media', 'CertificateMediaController');
            Route::apiResource('user.assessments-made', 'AssessmentMadeController');
            Route::apiResource('user.work-experiences-archive', 'WorkExperienceArchiveController');
            Route::apiResource('user.work-experiences.templates', 'WorkExperienceTemplateController');
            Route::apiResource('user.permissions', 'PermissionController');
            Route::apiResource('user.user-medias', 'UserMediaController');
            Route::apiResource('user.user-changes', 'UserChangeController');
            Route::apiResource('user.australian-families', 'AustralianFamilyController');
            Route::apiResource('user.visa-histories', 'UserVisaHistoryController');
            Route::apiResource('user.trip-histories', 'UserTripHistoryController');
            Route::apiResource('user.assessments', 'UserAssessmentController');
            Route::apiResource('user.gaps', 'GapController');
            Route::apiResource('user.scenarios', 'ScenarioController');
//            Route::apiResource('user.scenarios', 'ScenarioController');
            Route::apiResource('user.user-militaries', 'UserMilitaryController');

            Route::post('apply/family', 'ApplyController@storeFamily');
            Route::delete('apply/family', 'ApplyController@deleteFamily');

            Route::apiResource('apply', 'ApplyController');
            Route::apiResource('apply.family', 'ApplyFamilyController');
            Route::apiResource('apply.media', 'ApplyMediaController');
            Route::apiResource('apply.group', 'ApplyGroupController');
            Route::apiResource('apply.group.mission', 'ApplyGroupMissionController');
            Route::apiResource('apply.group.mission.adminstep', 'ApplyGroupAdminStepController');
            Route::apiResource('apply.group.mission.structure', 'ApplyGroupStructureController');
            Route::apiResource('apply.group.mission.structure.form', 'ApplyGroupFormController');
            Route::apiResource('apply.business-information', 'BusinessInformationController');
            Route::apiResource('apply.business-information.company-information', 'CompanyInformationController');
            Route::apiResource('company-information-shareholder', 'CompanyInformationShareholderController');
            Route::apiResource('business-name-information', 'BusinessNameInformationController');
            Route::apiResource('business-start-operating', 'BusinessStartOperatingController');
            Route::apiResource('migration-agent-comments', 'MigrationAgentCommentController');


            Route::apiResource('mission', 'MissionController');

            Route::apiResource('expert', 'ExpertController');

            Route::apiResource('group', 'GroupController');

            Route::apiResource('group.mission', 'GroupMissionController');

            Route::apiResource('group.mission.structure', 'GroupStructureController');

            Route::apiResource('group.mission.structure.form', 'GroupFormController');

            Route::apiResource('template', 'TemplateController');
            Route::apiResource('template-categories', 'TemplateCategoryController');

            Route::apiResource('admin_job', 'AdminJobController');
            Route::apiResource('contract-packages', 'ContractPackageController');
            Route::apiResource('user-alerts', 'UserAlertController');
            Route::apiResource('repeat-user-alert', 'RepeatUserAlertController');
            Route::apiResource('user-list', 'UserListController');

            // action plans $ setting
            Route::apiResource('action_plans', 'ActionPlanController');
            Route::group(['prefix' => 'action_plan_setting'], function () {
                Route::post('update-comment', 'ActionPlanSettingController@updateComment');
                Route::post('update-completed', 'ActionPlanSettingController@updateCompleted');
                Route::post('update-notification', 'ActionPlanSettingController@updateNotification');
                Route::get('get-toolbar-notifications', 'ActionPlanSettingController@getToolbarNotifications');
            });


        });

//        Route::group(['prefix' => 'v3', 'namespace' => 'V3'], function () {
//            Route::apiResource('users', 'UserController');
//        });
    });

});


Route::group(['prefix' => 'micro-service/', 'namespace' => 'Api\MicroService'], function () {

    Route::group(['prefix' => 'translate/'], function () {
        Route::any('/', [TranslateController::class, 'googleTranslate']);
        Route::any('/languages', [TranslateController::class, 'GoogleTranslateLanguage']);
    });

    Route::get('convert-jalali-to-miladi', [ConvertDateController::class, 'JalaliToMiladi']);
    Route::get('convert-miladi-to-jalali', [ConvertDateController::class, 'MiladiToJalali']);
    Route::get('countries', [CountriesController::class, 'countries']);
    Route::get('languages', [LanguagesController::class, 'languages']);
    Route::get('instagram', [InstagramController::class, 'getEvents']);


});


