<?php

use hexa_package_originality\Http\Controllers\OriginalityController;
use hexa_package_originality\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'locked', 'system_lock', 'two_factor', 'role'])->group(function () {
    Route::get('originality/settings', [SettingsController::class, 'index'])->name('originality.settings');
    Route::post('originality/settings', [SettingsController::class, 'save'])->name('originality.settings.save');
    Route::post('originality/settings/test', [SettingsController::class, 'test'])->name('originality.settings.test');
    Route::post('originality/test', [OriginalityController::class, 'testConnection'])->name('originality.test');
    Route::get('raw-originality', [OriginalityController::class, 'raw'])->name('originality.raw');
    Route::post('originality/detect', [OriginalityController::class, 'detect'])->name('originality.detect');
});
