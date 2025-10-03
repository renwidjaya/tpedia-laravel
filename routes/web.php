<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pages\HomePage;
use App\Http\Middleware\SessionUserCheck;
use App\Http\Middleware\SessionUserAdminCheck;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\kerusakan\TTroubleController;
use App\Http\Controllers\authentications\AuthController;
use App\Http\Controllers\kerusakan\TPengertianController;

// ======================
// LOGIN PAGE
// ======================
Route::get('/tpmanagement', [LoginBasic::class, 'indexAdmin'])->name('auth.admin');
Route::get('/login', [LoginBasic::class, 'indexUser'])->name('auth.user');

// ======================
// AUTH PROCESS
// ======================
Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.admin');
Route::post('/login/user', [AuthController::class, 'loginUser'])->name('login.user');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ======================
// ROUTE USER 
// ======================
Route::group(['middleware' => SessionUserCheck::class], function () {
    // Homebase
    Route::get('/', [TTroubleController::class, 'index'])->name('home');
    Route::get('/detail-kerusakan/{id}', [TTroubleController::class, 'detail'])->name('detail-kerusakan');

    // Pengertian
    Route::get('/pengertian', [TPengertianController::class, 'indexUser'])->name('pengertian');
    Route::get('/detail-pengertian/{id}', [TPengertianController::class, 'detailUser'])->name('detail-pengertian');
});

// ======================
// ROUTE ADMIN
// ======================
Route::group(['prefix' => 'admin', 'middleware' => SessionUserAdminCheck::class], function()
{
    Route::get('/dashboard', [TTroubleController::class, 'adminDasboard'])->name('admin-dashboard');

    // Route Master Data
    Route::prefix('master')->group(function () {
        //Trouble
        Route::get('kerusakan', [TTroubleController::class, 'adminTroubleList'])->name('master-trouble');
        Route::get('datatables/kerusakan', [TTroubleController::class, 'dataTablesKerusakan'])->name('datatable.kerusakan');
        Route::post('kerusakan', [TTroubleController::class, 'adminTroubleStore'])->name('admin.trouble.store');
        Route::get('kerusakan/{id}', [TTroubleController::class, 'adminTroubleDetail'])->name('admin.trouble.detail');
        Route::put('kerusakan/{id}', [TTroubleController::class, 'adminTroubleUpdate'])->name('admin.trouble.update');
        Route::delete('kerusakan/{id}', [TTroubleController::class, 'adminTroubleDestroy'])->name('admin.trouble.destroy');
        // Langkah Periksa
        Route::post('langkah-periksa/{id}', [TTroubleController::class, 'addLangkahPeriksa'])->name('admin.langkahPeriksa.store');
        Route::put('langkah-periksa-detail/{id}', [TTroubleController::class, 'editLangkahPeriksa'])->name('admin.langkahPeriksa.edit');
        Route::delete('langkah-periksa-detail/{id}', [TTroubleController::class, 'destroyLangkahPeriksa'])->name('admin.langkahPeriksa.destroy');

        // Pengertian
        Route::get('pengertian', [TPengertianController::class, 'index'])->name('pengertian.index');
        Route::get('datatables/pengertian', [TPengertianController::class, 'dataTablePengertian'])->name('datatable.pengertian');
        Route::post('pengertian-store', [TPengertianController::class, 'store'])->name('pengertian.store');
        Route::put('pengertian-update/{id}', [TPengertianController::class, 'update'])->name('pengertian.update');
        Route::delete('pengertian-destroy/{id}', [TPengertianController::class, 'destroy'])->name('pengertian.destroy');

        // User Management
        Route::get('user', [AuthController::class, 'user'])->name('master-user');
        Route::get('datatable/user', [AuthController::class, 'datatableUser'])->name('datatable-user');
        Route::post('store-user', [AuthController::class, 'store'])->name('user.store');
        Route::put('update-user/{id}', [AuthController::class, 'update'])->name('user.update');
        Route::delete('destroy-user/{id}', [AuthController::class, 'destroy'])->name('user.destroy');
    });
});
