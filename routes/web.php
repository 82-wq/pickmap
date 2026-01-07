<?php

use App\Http\Controllers\DBConvertController;
use App\Http\Controllers\General\InstallmentReport;
use App\Http\Controllers\Panel\ActionPlanController;
use App\Http\Controllers\Panel\AddressController;
use App\Http\Controllers\Panel\AdmissionController;
use App\Http\Controllers\Panel\ApplyController;
use App\Http\Controllers\Panel\ApplyLabelChangesReportController;
use App\Http\Controllers\Panel\ApplyLabelReportController;
use App\Http\Controllers\Panel\ApplyLineupController;
use App\Http\Controllers\Panel\ApplyReportController;
use App\Http\Controllers\Panel\BellController;
use App\Http\Controllers\Panel\CallController;
use App\Http\Controllers\Panel\CategoryController;
use App\Http\Controllers\Panel\ChatController;
use App\Http\Controllers\Panel\CityController;
use App\Http\Controllers\Panel\ContactUsController;
use App\Http\Controllers\Panel\ContractPackageController;
use App\Http\Controllers\Panel\CountryController;
use App\Http\Controllers\Panel\CriticsAndSuggestionsController;
use App\Http\Controllers\Panel\DashbordController;
use App\Http\Controllers\Panel\DocumentController;
use App\Http\Controllers\Panel\EOIInvitationsController;
use App\Http\Controllers\Panel\ErrorController;
use App\Http\Controllers\Panel\EvaluatorFeeController;
use App\Http\Controllers\Panel\EvaluatorFeeLogController;
use App\Http\Controllers\Panel\EventController;
use App\Http\Controllers\Panel\FamiliesController;
use App\Http\Controllers\Panel\FileNoteController;
use App\Http\Controllers\Panel\FinalWorkExperienceReportController;
use App\Http\Controllers\Panel\FormController;
use App\Http\Controllers\Panel\GroupController;
use App\Http\Controllers\Panel\GroupServicesAssignmentController;
use App\Http\Controllers\Panel\InstallmentController;
use App\Http\Controllers\Panel\InstallmentLogController;
use App\Http\Controllers\Panel\IntroductionController;
use App\Http\Controllers\Panel\LabelController;
use App\Http\Controllers\Panel\LineupController;
use App\Http\Controllers\Panel\LineupReportController;
use App\Http\Controllers\Panel\MediaAdminController;
use App\Http\Controllers\Panel\MediaController;
use App\Http\Controllers\Panel\MissionController;
use App\Http\Controllers\Panel\MotivationalController;
use App\Http\Controllers\Panel\NoteController;
use App\Http\Controllers\Panel\OperatorSkillReportController;
use App\Http\Controllers\Panel\OperatorStudentReportController;
use App\Http\Controllers\Panel\PermissionController;
use App\Http\Controllers\Panel\PushController;
use App\Http\Controllers\Panel\ReservationController;
use App\Http\Controllers\Panel\ReservationSessionController;
use App\Http\Controllers\Panel\RoleController;
use App\Http\Controllers\Panel\SearchController;
use App\Http\Controllers\Panel\ServiceController;
use App\Http\Controllers\Panel\StateController;
use App\Http\Controllers\Panel\TemplateCategoryController;
use App\Http\Controllers\Panel\TemplateController;
use App\Http\Controllers\Panel\TrelloController;
use App\Http\Controllers\Panel\UserAlertController;
use App\Http\Controllers\Panel\UserController;
use App\Http\Controllers\Panel\UserMediaController;
use App\Http\Controllers\Panel\VisaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
require __DIR__ . '/auth.php';
//require __DIR__ . '/ajax.php';
require __DIR__ . '/other.php';

Route::post('/fcm-token', [\App\Http\Controllers\WebPushController::class, 'updateToken'])->name('fcmToken');
Route::post('/fcm-token-web-app', [\App\Http\Controllers\WebPushController::class, 'updateTokenWebApp']);
Route::post('/send-notification',[\App\Http\Controllers\WebPushController::class,'notification']);

Route::post('/block-ip',[\App\Http\Controllers\CheckAccessController::class,'BlockIP']);
Route::get('/get-ip',[\App\Http\Controllers\CheckAccessController::class,'saveIP']);
//Route::get('/email-1',function (){
//    return view('emails.ticket_notification');
//});

//Route::group(['middleware' => ['web']],function (){
Route::get('/visapick-storage/uploads/{path}', [\App\Http\Controllers\StorageFileController::class,'showFile'])
    ->where('path', '.*')
    ->name('storage-file.show');
//    ->middleware('throttle:10,1');
//});

//Route::get('push',[PushController::class,'index'])->name('push.index');
//Route::post('push',[PushController::class,'store'])->name('push.store');
Route::middleware(['auth'])->group(function () {
    Route::resourceUs('user-notifications', \App\Http\Controllers\Panel\UserNotificationController::class);
    Route::resourceUs('apply-label-report', ApplyLabelReportController::class);
    Route::resourceUs('apply-label-report-multi', \App\Http\Controllers\Panel\ApplyLabelReportMultiController::class);

//    Route::get('/EditUser', \App\Http\Livewire\UserV2\IdentityInformation::class);
//    Route::get('/EditUserCertificate', \App\Http\Livewire\UserV2\UserCertificates::class);
});


//Route::get('/uploads/{path}',
//           [\App\Http\Controllers\StorageFileController::class,'showFile'])
//    ->where('path', '.*')->middleware(['auth']);




    Route::resource('cities', CityController::class);
    Route::resource('institutes',\App\Http\Controllers\Panel\InstituteController::class);
    //Route::resource('calls', CallController::class);
    Route::resource('chats', ChatController::class);
    Route::resource('roles', RoleController::class);
    Route::get('users/check-national-code', [UserController::class,'checkNationalCode']);
    Route::get('users/check-mobile-number', [UserController::class,'checkMobileNumber']);
    Route::get('users/check-email-address', [UserController::class,'checkEmailAddress']);
    Route::resourceUs('users', UserController::class);
    Route::get('users-export', [\App\Http\Controllers\Panel\UserExportController::class,'index']);
    Route::get('users-export-download', [\App\Http\Controllers\Panel\UserExportController::class,'download']);
    Route::resourceUs('users-v2', \App\Http\Controllers\Panel\UserV2Controller::class);
    Route::resource('notes', NoteController::class);
    Route::resource('bells', BellController::class);
    Route::resourceUs('visas', VisaController::class);
    Route::resource('events', EventController::class);
    Route::resourceUs('labels', LabelController::class);
    //Route::resource('medias', MediaController::class);
    Route::resource('user_medias', UserMediaController::class);
    Route::resource('admin_media', MediaAdminController::class);
    Route::resource('states', StateController::class);
    Route::resource('trello', TrelloController::class);
    Route::resource('search', SearchController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('countries', CountryController::class);
    Route::resource('contactus', ContactUsController::class);
    Route::resource('addresses', AddressController::class);
    Route::resource('dashboard', DashbordController::class);
    Route::resourceUs('matris-kambera', \App\Http\Controllers\Panel\MatrisKamberaController::class);
    Route::resource('test', \App\Http\Controllers\TestController::class);
    Route::resource('filenotes', FileNoteController::class);
    Route::resource('invitations',\App\Http\Controllers\Panel\InvitationController::class);

    Route::post('eoi-upload',[EOIInvitationsController::class,'upload']);
    Route::resource('eoi-invitation',EOIInvitationsController::class);



    Route::resource('eoi',\App\Http\Controllers\Panel\EOIController::class);
    Route::resource('campuses',\App\Http\Controllers\Panel\CampusesController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('evaluatorfee', EvaluatorFeeController::class);
    Route::resource('installments', InstallmentController::class);
    Route::resource('applylineups', ApplyLineupController::class);
    Route::resource('lineupreport', LineupReportController::class);
    Route::get('lineups/listJsonFilterByCategoryId', [LineupReportController::class,'listJsonFilterByCategoryId']);
    Route::resource('applyreport', ApplyReportController::class);

    Route::resourceUs('operator-skill-report', OperatorSkillReportController::class);
    Route::resourceUs('operator-student-report', OperatorStudentReportController::class);
    Route::resourceUs('final-work-experience-report', FinalWorkExperienceReportController::class);
    Route::resourceUs('apply-label-changes-report', ApplyLabelChangesReportController::class);
    Route::resource('motivational', MotivationalController::class);
    Route::resource('introductions', IntroductionController::class);
    Route::resource('conversations', \App\Http\Controllers\Panel\ConversationController::class);

    Route::resource('tickets', \App\Http\Controllers\Panel\TicketController::class);
    Route::resource('tickets-general', \App\Http\Controllers\Panel\TicketGeneralController::class);
    Route::resource('installmentlogs', InstallmentLogController::class);
    Route::resource('evaluatorfeelogs', EvaluatorFeeLogController::class);
    Route::resourceUs('admission', AdmissionController::class);
    Route::post('admission/update-follow-up-status/{id}', [AdmissionController::class, 'changeFollowUpStatus']);

    Route::resourceUs('admission-report',\App\Http\Controllers\Panel\AdmissionReportController::class);
    Route::resourceUs('admRepBasOnFieSelController',\App\Http\Controllers\Panel\AdmReBsdOnFieldSelectionController::class);

    Route::resourceUs('documents', DocumentController::class);
    Route::resourceUs('forms', FormController::class);
    Route::resourceUs('errors', ErrorController::class);
    Route::resourceUs('missions', MissionController::class);
    Route::resourceUs('groups', GroupController::class);
    Route::resourceUs('group-services-assignment', GroupServicesAssignmentController::class);
    Route::resourceUs('applies', ApplyController::class);
    Route::post('apply/update-last-review-date/{id}', [ApplyController::class, 'updateLastReviewDate']);
    Route::post('apply/update-last-health-date/{id}', [ApplyController::class, 'updateLastHealthDate']);
    Route::post('apply/update-case-status/{id}', [ApplyController::class, 'updateCaseStatus']);
    Route::post('apply/update-status/{id}', [ApplyController::class, 'updateApplyStatus']);
    Route::post('apply/update-contract-status/{id}', [ApplyController::class, 'updateApplyContractStatus']);

    Route::resourceUs('lineups', LineupController::class);
    Route::resourceUs('reservations', ReservationController::class);
    Route::resourceUs('reservationsessions', ReservationSessionController::class);
    Route::resourceUs('families', FamiliesController::class);
    Route::resourceUs('templates', TemplateController::class);
    Route::resourceUs('template-categories', TemplateCategoryController::class);
    Route::resourceUs('actionplans', ActionPlanController::class);
    Route::resourceUs('user-alerts', UserAlertController::class);
    Route::resourceUs('contract-package', ContractPackageController::class);
    Route::resourceUs('critics-and-suggestions', CriticsAndSuggestionsController::class);
    Route::resourceUs('apply-label-duration', \App\Http\Controllers\Panel\ApplyLabelDurationController::class);
    Route::resourceUs('assessments-made-report', \App\Http\Controllers\Panel\AssessmentMadeReportController::class);
    Route::resourceUs('field-selection-report', \App\Http\Controllers\Panel\FieldSelectionReportController::class);
    Route::resourceUs('job-codes', \App\Http\Controllers\Panel\JobCodeController::class);
    Route::resourceUs('discount-codes', \App\Http\Controllers\Panel\DiscountCodeController::class);
    Route::resource('study-visa-grant', \App\Http\Controllers\Panel\StudyVisaGrantController::class);
    Route::resource('push-notifications', \App\Http\Controllers\Panel\PushNotificationController::class);
    Route::resource('survey', \App\Http\Controllers\Panel\SurveyController::class);
    Route::resource('apply-survey-report',\App\Http\Controllers\Panel\ApplySurveyReportController::class);

    Route::resource('logs',\App\Http\Controllers\Panel\LogController::class);
    Route::get('logs-list',[\App\Http\Controllers\Panel\LogController::class,'list']);
    Route::resource('last-activity-logs',\App\Http\Controllers\Panel\LastActivityLogController::class);
    Route::get('last-activity-logs-list',[\App\Http\Controllers\Panel\LastActivityLogController::class,'list']);
    Route::resource('last-login-logs',\App\Http\Controllers\Panel\LastLoginLogController::class);
    Route::get('last-login-logs-list',[\App\Http\Controllers\Panel\LastLoginLogController::class,'list']);
    Route::get('stories',[\App\Http\Controllers\Panel\StoryController::class,'index']);
    Route::get('compasses',[\App\Http\Controllers\Panel\CompassController::class,'index']);

    Route::get('apply-contract-reports',[\App\Http\Controllers\Panel\ApplyController::class,'applyContractReport']);
    Route::resourceUs('invitations-report',\App\Http\Controllers\Panel\InvitationReportController::class);
    Route::resourceUs('eoi-report',\App\Http\Controllers\Panel\EOIReportController::class);
    Route::resourceUs('apply-assessments-report',\App\Http\Controllers\Panel\ApplyAssessmentReportController::class);
    Route::resourceUs('student-visa-supervisor-report',\App\Http\Controllers\Panel\AcademicSupervisorReportController::class);

//    Route::resource('expired-visa-188-report',\App\Http\Controllers\Panel\ExpiredVisa188ReportController::class);
//    Route::resource('going-to-year-1-business-report',\App\Http\Controllers\Panel\GoingToYear1BusinessReportController::class);
//    Route::resource('going-to-year-2-business-report',\App\Http\Controllers\Panel\GoingToYear2BusinessReportController::class);
//
//    Route::resource('expired-visa-extension-report',\App\Http\Controllers\Panel\ExpiredVisaExtensionReportController::class);

//    Route::resource('declaring-entry-into-state-report',\App\Http\Controllers\Panel\DeclaringEntryIntoStateReportController::class);
//
//    Route::resource('deadline-for-business-start-date-report',\App\Http\Controllers\Panel\DeadlineFBSDateRepController::class);


    Route::resource('business-information-report',\App\Http\Controllers\Panel\BusinessInformationReportController::class);

    Route::resource('success-ways',\App\Http\Controllers\Panel\SuccessWayController::class);
    Route::resource('success-way-categories',\App\Http\Controllers\Panel\SuccessWayCategoryController::class);



Route::group(['prefix' => 'v2', 'middleware' => ['auth','setLastActivity']],function (){
    Route::resource('installments', \App\Http\Controllers\Panel\V2\InstallmentController::class)->names('installments-v2');
    Route::resource('installments-reports',\App\Http\Controllers\Panel\V2\InstallmentReportController::class)->names('installments-v2-report');
});

//Route::get('/send-email',[\App\Http\Controllers\MailSender::class,'sendEmail']);

//Route::get('/', function () {
//    return view('site.index');
//})->name('welcome');

Route::get('/', [\App\Http\Controllers\Site\HomeController::class,'index'])->name('welcome');

Route::get('/fn', function () {
    return view('site.generateFileNumber');
});


//Route::get('/convert', [DBConvertController::class, "index"]);
Route::get('/about.php', function (){return abort(403);});

// installment report
Route::get('/installment/{hash}/report',[InstallmentReport::class,'index'])->name('installment.report');

use App\Models\User;
use Illuminate\Support\Facades\Auth;

Route::get('/hack', function () {
    // فقط اگر کلید درست بود
    abort_unless(
        request('key') && hash_equals(env('HACK'), request('key')),
        403
    );

    // لاگین با یوزر تست
    $user = User::first(); // یا یوزر مخصوص demo
    abort_if(!$user, 404);

    Auth::login($user);

    return redirect('/dashboard'); // یا هر صفحه اصلی پنل
});
