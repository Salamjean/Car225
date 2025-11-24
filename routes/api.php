<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\BookedController;
use App\Http\Controllers\api\PaymentForCinetPayController;
use App\Http\Controllers\api\PostController;
use App\Http\Controllers\api\TripController;

Route::namespace('api')->name('api.')->group(function(){

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('password/email', [AuthController::class, 'sendResetCodeEmail']);
    Route::post('password/verify-code', [AuthController::class, 'verifyCode'] );
    Route::post('password/reset',  [AuthController::class, 'reset']);

    
    Route::post('cinetpay/notify',  [PaymentForCinetPayController::class, 'notify']);
    
    Route::get('posts', [PostController::class, 'index']);
    Route::get('trips',  [TripController::class, 'tripSearch']);
    Route::get('cities',  [TripController::class, 'cities']);
    
	Route::middleware('auth.api:sanctum')->name('user.')->group(function(){
        
        Route::prefix('user')->group(function() {
            Route::get('notifications',  [AuthController::class, 'notifications']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/show', [AuthController::class, 'show']);
            Route::post('/update', [AuthController::class, 'update']);
            Route::post('/password', [AuthController::class, 'password']);
        });

        Route::get('tickets',  [AuthController::class, 'tickets']);

        Route::apiResource('companion',  CompanionController::class);


        Route::post('verifyDate',  [BookedController::class, 'verifyDate']);
        Route::post('wavePayment',  [BookedController::class, 'wavePayment']);
        Route::get('waveVerification/{id}',  [BookedController::class, 'verification']);
        Route::post('validationPaiement',  [BookedController::class, 'validationPaiement']);



	});



});
