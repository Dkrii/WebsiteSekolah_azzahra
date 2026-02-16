<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\RegistrationController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Legacy routes for the old custom admin panel.
| These routes are prefixed with /admin-legacy.
| and protected by the 'auth' middleware.
|
*/

Route::prefix('admin-legacy')->middleware(['auth', 'can:access-admin'])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('can:manage-content')->group(function () {
        // Berita Management
        Route::resource('berita', BeritaController::class)->except(['show']);

        // Galeri Management
        Route::resource('galeri', GaleriController::class)->except(['show']);
        Route::post('galeri/{galeri}/videos', [GaleriController::class, 'storeVideo'])->name('galeri.videos.store');
        Route::delete('galeri/{galeri}/videos/{video}', [GaleriController::class, 'destroyVideo'])->name('galeri.videos.destroy');

        // Program Agenda Management
        Route::resource('kegiatan', KegiatanController::class)->except(['show']);

        // Contact Message Management
        Route::patch('messages/{id}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
    });

    // Pendaftaran Management
    Route::get('pendaftaran', [RegistrationController::class, 'index'])
        ->middleware('can:ppdb.view')
        ->name('pendaftaran.index');
    Route::get('pendaftaran/export', [RegistrationController::class, 'export'])
        ->middleware('can:ppdb.export')
        ->name('pendaftaran.export');
    Route::get('pendaftaran/export/file/{token}/{type}', [RegistrationController::class, 'downloadExportFile'])
        ->middleware('can:ppdb.export')
        ->name('pendaftaran.export.file');
    Route::get('pendaftaran/{id}', [RegistrationController::class, 'show'])
        ->middleware('can:ppdb.view')
        ->name('pendaftaran.show');
    Route::put('pendaftaran/{id}/status', [RegistrationController::class, 'updateStatus'])
        ->middleware('can:ppdb.update-status')
        ->name('pendaftaran.updateStatus');
});
