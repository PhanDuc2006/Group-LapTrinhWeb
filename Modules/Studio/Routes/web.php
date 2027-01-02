<?php

use Illuminate\Support\Facades\Route;
use App\Training\Routes as ExampleRoutes;

// Đây là điểm vào thực hành, không tuyên bố module nghiệp vụ đã hoàn thành.
// Scanner lõi đã bọc web + module.active:Studio; vẫn phải thêm auth/can ở đây.
Route::redirect('/modules/studio', '/modules/studio/examples')
    ->middleware(['auth', 'can:access Studio'])->name('modules.studio.index');
ExampleRoutes::register('Studio', 'studio');
use Modules\Studio\Http\Controllers\FieldController;
use Modules\Studio\Http\Controllers\LayoutController;

Route::middleware(['auth', 'can:access Studio'])
    ->prefix('modules/studio')
    ->name('modules.studio.')
    ->group(function () {
        Route::get('/layout', [LayoutController::class, 'index'])
            ->name('layout.index');

        Route::post('/layout', [LayoutController::class, 'store'])
            ->name('layout.store');
        Route::get('/fields', [FieldController::class, 'index'])
            ->name('fields.index');

        Route::post('/fields', [FieldController::class, 'store'])
            ->name('fields.store');

        Route::delete('/fields/{field}', [FieldController::class, 'destroy'])
            ->name('fields.destroy');
    });

