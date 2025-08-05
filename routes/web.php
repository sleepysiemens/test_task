<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationController;

Route::get('/', function () {
    return view('welcome');
});


Route::group(['middleware' => ['verify_api_token'], 'prefix' => 'api/'], function () {
    Route::group(['prefix' => 'organizations/'] ,function () {
        Route::get('building', [OrganizationController::class, 'organizationsInBuilding'])->name('api.organizations-in-building');
        Route::get('activity', [OrganizationController::class, 'organizationsByActivity'])->name('api.organizations-by-activity');
        Route::get('by-geo', [OrganizationController::class, 'organizationsByGeo'])->name('api.organization-by-geo');
        Route::get('show', [OrganizationController::class, 'organizationById'])->name('api.organization-show');
        Route::get('activity-full', [OrganizationController::class, 'organizationsByActivityFull'])->name('api.organizations-by-activity-full');
        Route::get('by-name', [OrganizationController::class, 'organizationByName'])->name('api.organization-by-name');
    });
});

Route::get('test', [\App\Http\Controllers\TestController::class, 'index']);
