<?php

use App\Http\Controllers\Admin\AdvertisementController;
use App\Http\Controllers\Admin\AgeGroupController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\UnifiSiteController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'index'])->name('portal.home');
Route::post('/portal/age-group', [PortalController::class, 'selectAgeGroup'])
    ->name('portal.age-group');
Route::get('/promotions/{advertisement}/video', [PortalController::class, 'video'])
    ->name('portal.advertisements.video');

Route::get('/admin/login', [SessionController::class, 'create'])->name('login');
Route::post('/admin/login', [SessionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::resource('branches', BranchController::class)->except('show');
    Route::resource('unifi-sites', UnifiSiteController::class)
        ->except('show')
        ->parameters(['unifi-sites' => 'unifi_site']);
    Route::resource('age-groups', AgeGroupController::class)
        ->except('show')
        ->parameters(['age-groups' => 'age_group']);
    Route::resource('advertisements', AdvertisementController::class)->except('show');
    Route::get('/advertisements/{advertisement}/video', [AdvertisementController::class, 'video'])
        ->name('advertisements.video');
});
