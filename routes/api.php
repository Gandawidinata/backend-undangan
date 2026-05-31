<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MempelaiController;
use App\Http\Controllers\Api\AcaraController;
use App\Http\Controllers\Api\GaleriController;
use App\Http\Controllers\Api\TamuController;
use App\Http\Controllers\Api\RsvpController;
use App\Http\Controllers\Api\UcapanController;
use App\Http\Controllers\Api\RekeningController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\AuthController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// PUBLIC ROUTE
Route::get('tamu/{slug}', [TamuController::class, 'showBySlug']);
Route::get('tamu-slug/{slug}', [TamuController::class, 'getBySlug']);
Route::get('ucapan', [UcapanController::class, 'index']);
Route::post('rsvp', [RsvpController::class, 'store']);
Route::post('ucapan', [UcapanController::class, 'store']);

// PROTECTED ADMIN
Route::middleware('auth:sanctum')->group(function () {

    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('mempelai', MempelaiController::class);
    Route::apiResource('acara', AcaraController::class);
    Route::apiResource('galeri', GaleriController::class);
    Route::apiResource('tamu', TamuController::class);
    Route::apiResource('rekening', RekeningController::class);
    Route::apiResource('setting', SettingController::class);
});