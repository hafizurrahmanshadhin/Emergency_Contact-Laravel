<?php

use App\Http\Controllers\Api\Contact\ContactController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\Notification\EmergencyController;
use App\Http\Controllers\Api\Notification\FirebaseTokenController;
use App\Http\Controllers\Api\Notification\NotificationController;
use App\Http\Controllers\Api\Profile\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.jwt')->group(function () {
    // This routes are for profile of the logged in user.
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index');
        Route::post('/profile/update', 'update');
        Route::put('/user/address', 'addAddress');
        Route::delete('/profile/delete', 'destroy');
    });

    // This routes are for contacts of the logged in user.
    Route::controller(ContactController::class)->group(function () {
        Route::get('/contacts', 'index');
        Route::get('/contacts/{contact}', 'show');
        Route::post('/contacts/store', 'store');
        Route::post('/contacts/{contact}', 'update');
        Route::delete('/contacts/{contact}', 'destroy');
    });

    // Firebase Token Routes
    Route::controller(FirebaseTokenController::class)->group(function () {
        Route::post('/firebase/token/add', 'StoreFirebaseToken');
        Route::post('/firebase/token/get', 'GetFirebaseToken');
        Route::post('/firebase/token/delete', 'DeleteFirebaseToken');
    });

    // Emergency Route for sending emergency notification
    Route::post('/emergency', [EmergencyController::class, 'sendEmergency']);
    Route::controller(NotificationController::class)->group(function () {
        Route::get('/notifications', 'getNotifications');
        Route::post('/notifications/mark-read', 'markAsRead');
    });
});

// This route is for getting terms and conditions and privacy policy.
Route::get('contents', [ContentController::class, 'index']);

// This route is for restoring the user account after deletion.
Route::post('profile/restore', [ProfileController::class, 'restore']);
