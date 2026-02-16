<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ─── Public Pages ────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/program', [ProgramController::class, 'index'])->name('program');

Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
Route::get('/galeri/{slug}', [GaleriController::class, 'show'])->name('galeri.show');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/info-spmb', [RegistrationController::class, 'info'])->name('spmb.info');
Route::get('/info-ppdb', function () {
    return redirect()->route('spmb.info');
})->name('ppdb.info');
Route::get('/spmb/brosur', [RegistrationController::class, 'downloadBrochure'])->name('spmb.brochure.download');
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('pendaftaran');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('pendaftaran.store');

Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');

Route::get('/pengumuman', function () {
    return redirect()->route('berita.index', ['category' => 'pengumuman']);
})->name('pengumuman');

Route::get('/prestasi', function () {
    return redirect()->route('berita.index', ['category' => 'prestasi']);
})->name('prestasi');

Route::get('/guru-staff', [ProfilController::class, 'teachers'])->name('guru.staff');

Route::view('/kebijakan-privasi', 'legal.privacy')->name('privacy');
Route::view('/syarat-ketentuan', 'legal.terms')->name('terms');

// ─── Authentication ──────────────────────────────────────────────
// Redirect login attempts to Filament admin
Route::redirect('/admin', '/panel')->name('admin.redirect');
Route::get('/admin/{any}', function () {
    return redirect('/panel');
})->where('any', '.*');

Route::get('/login', function () {
    return redirect('/panel/login');
})->name('login');
