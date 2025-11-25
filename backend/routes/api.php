<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\MoodleCourseController;  // <== Corrigé ici





use App\Http\Controllers\Api\SystemSettingsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ImportController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\TuteurController;
use App\Http\Controllers\Api\PackController;
use \App\Http\Controllers\Api\AbonmentController;


Route::prefix('v1')->group(function () {
    // Route::post('payments/paypal/create', [PaymentController::class, 'create']);
    // Route::post('payments/paypal/capture', [PaymentController::class, 'capture']);
  Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{id}', [CourseController::class, 'show']);
Route::get('/moodle/courses', [MoodleCourseController::class, 'index']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
    Route::middleware('auth:api')->post('logout', [AuthController::class, 'logout']);
    Route::post('import/personnes', [ImportController::class, 'importPersonnes']);
    // Route::middleware(['auth:api'])->get('/admin/paiements', [PaymentController::class, 'listAll']);
    Route::middleware('auth:api')->group(function () {
        Route::post('/admin/register-role', [AdminController::class, 'registerRole']);
    });
    Route::get('/test-moodle', function () {
    $response = Http::get('http://localhost:8080/webservice/rest/server.php', [
        'wstoken' => 'ee81edcf4a3f9179386cf98d15e4d0f7',
        'wsfunction' => 'core_course_get_courses',
        'moodlewsrestformat' => 'json',
    ]);
    
    return [
        'status' => $response->status(),
        'headers' => $response->headers(),
        'body' => $response->body(),
        'json' => $response->json(),
    ];
});
    Route::middleware('auth:api')->post('/tuteur/link-apprenant', [TuteurController::class, 'linkToApprenant']);
    Route::middleware('auth:api')->get('/tuteur/mes-apprenants', [TuteurController::class, 'mesApprenants']);
    // Route::middleware('auth:api')->post('/tuteur/pay/init', [PaymentController::class, 'tuteurPayInit']);
    Route::middleware('auth:api')->get('/packs', [PackController::class, 'index']);
    Route::middleware('auth:api')->get('/user', function (Request $request) {
        // Load the linked 'personne' data
        $compte = $request->user()->load('personne');

        return response()->json([
            'id' => $compte->id,
            'email' => $compte->email,
            'role' => $compte->role,
            'nom' => $compte->personne->nom,
            'prenom' => $compte->personne->prenom,
            'personne_id' => $compte->personne->id,
        ]);
    });
    // route for checking pack and abonmment
    Route::middleware('auth:api')->get('/abonements/check', [AbonmentController::class, 'seePackAbonmenet']);


    // Route::post('/payments/bank-transfer', [PaymentController::class, 'uploadVirement']);
    Route::middleware('auth:api')->prefix('payments')->group(function () {
        Route::post('/paypal/create', [PaymentController::class, 'create']);
        Route::post('/paypal/capture', [PaymentController::class, 'capture']);
        Route::post('/bank-transfer', [PaymentController::class, 'uploadVirement']);
        Route::post('/tuteur/init', [PaymentController::class, 'tuteurPayInit']);
        Route::get('/list', [PaymentController::class, 'listAll']);
    });

    //dashboard statistics/functionalities
    Route::middleware(['auth:api'])->group(function () { //<- add admin only middleware here
        Route::get('/system/maintenance', [SystemSettingsController::class, 'status']);
        Route::post('/system/maintenance/toggle', [SystemSettingsController::class, 'toggle']);
    });

    Route::get('/test-moodle', [AuthController::class, 'testMoodle']);
    Route::get('/test-moodle-user', [AuthController::class, 'testMoodleUserCreation']);
    Route::get('/debug-moodle-params', [AuthController::class, 'debugMoodleParams']);

});
