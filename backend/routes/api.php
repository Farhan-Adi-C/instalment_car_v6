<?php

use App\Http\Controllers\AdminInstalmentController;
use App\Http\Controllers\AdminSocietyController;
use App\Http\Controllers\AuthAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {

    Route::post("/admin/login", [AuthAdminController::class, 'login']);
    Route::post("/admin/logout", [AuthAdminController::class, 'logout'])->middleware("auth:sanctum");

    Route::post("/admin/add-instalment", [AdminInstalmentController::class, 'store']);
    Route::get("/admin/instalments", [AdminInstalmentController::class, 'get']);
    Route::post("/admin/update-instalment/{id}", [AdminInstalmentController::class, 'update']);
    Route::delete("/admin/delete-instalment/{id}", [AdminInstalmentController::class, 'delete']);
    Route::get("/admin/get-month", [AdminInstalmentController::class, 'getMonth']);

    Route::post("/admin/add-society", [AdminSocietyController::class, 'store']);
    Route::get("/admin/get-society", [AdminSocietyController::class, 'get']);
    Route::post("/admin/get-society/{id}", [AdminSocietyController::class, 'getById']);
    Route::post("/admin/update-society/{id}", [AdminSocietyController::class, 'update']);  
    Route::delete("/admin/delete-society/{id}", [AdminSocietyController::class, 'delete']);

});

