<?php

use Illuminate\Support\Facades\Route;
//for backend testing

Route::group(['middleware'=>'TrackVisitors'],function() {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::view('/dashboard', 'admin.dashboard');

    Route::view('/test-register', 'test-register');


    Route::get('/mm',[\App\Http\Controllers\GeneralController::class, 'maintenanceManager'])->name('mm');



    Route::view('/{any}', 'app')->where('any', '^(?!api).*$');
});


Route::view('/test-register', 'test-register');