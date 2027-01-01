<?php

use Illuminate\Support\Facades\Route;
use App\Training\Routes as ExampleRoutes;

// Scanner lõi đã bọc web + module.active:Studio; vẫn phải thêm auth/can ở đây.
Route::redirect('/modules/studio', '/modules/studio/examples')
    ->middleware(['auth', 'can:access Studio'])->name('modules.studio.index');
ExampleRoutes::register('Studio', 'studio');

// Man hinh cua nhom. Khi co Controller thi thay Route::view bang dong route cua Controller.
Route::middleware(['auth', 'can:access Studio'])
    ->prefix('modules/studio')
    ->name('modules.studio.')
    ->group(function () {
        Route::view('/fields', 'studio::fields')->name('fields.index');     // MF-01
        Route::view('/layouts', 'studio::layout')->name('layouts.index');   // MF-02
        Route::view('/rules', 'studio::rules')->name('rules.index');        // MF-03
        Route::view('/versions', 'studio::versions')->name('versions.index'); // MF-05
    });
