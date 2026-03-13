<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\LevelModulController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [WelcomeController::class , 'index'])->name('welcome');

// Dashboard protected by Session Login
Route::middleware([\App\Http\Middleware\CheckUserSession::class])->group(function () {
    Route::get('dashboard', [DashboardController::class , 'index'])->name('dashboard');
    Route::get('dashboard/reset', [DashboardController::class , 'reset'])->name('dashboard.reset');
    Route::get('dashboard/modul/{id}', [DashboardController::class , 'set_modul'])->name('dashboard.set_modul');
});

Route::prefix('welcome')->group(function () {

    Route::get('/search_alur', [WelcomeController::class , 'search_alur']);
    Route::post('/cek_logout', [WelcomeController::class , 'cek_logout']);
    Route::get('/menu/{id}', [WelcomeController::class , 'menu']);
    Route::get('/help/{id}', [WelcomeController::class , 'help']);
    Route::get('/cariuser/{id}', [WelcomeController::class , 'cariuser']);
    Route::post('/change_language/{lang}/{i18}', [WelcomeController::class , 'change_language']);
    Route::post('/fd', [WelcomeController::class , 'fd']);

});

Route::prefix('level')->group(function () {
    Route::get('/', [LevelController::class , 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [LevelController::class , 'search']);
    Route::get('add', [LevelController::class , 'add']);
    Route::get('view/{id}', [LevelController::class , 'view']);
    Route::post('save/{save}', [LevelController::class , 'save']);
    Route::post('delete', [LevelController::class , 'delete']);
    Route::get('pdf', [LevelController::class , 'pdf']);
    Route::get('excel', [LevelController::class , 'excel']);
});

Route::prefix('levelmodul')->group(function () {
    Route::get('/', [LevelModulController::class , 'index']);
    Route::match(['get', 'post'], 'search', [LevelModulController::class , 'search']);
    Route::get('add', [LevelModulController::class , 'add']);
    Route::get('view/{id}', [LevelModulController::class , 'view']);
    Route::post('save/{save}', [LevelModulController::class , 'save']);
    Route::post('delete', [LevelModulController::class , 'delete']);
    Route::get('pdf', [LevelModulController::class , 'pdf']);
    Route::get('excel', [LevelModulController::class , 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('mahasiswa')->group(function () {
    Route::get('/', [MahasiswaController::class , 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [MahasiswaController::class , 'search']);
    Route::get('add', [MahasiswaController::class , 'add']);
    Route::get('view/{id}', [MahasiswaController::class , 'view']);
    Route::post('save/{save}', [MahasiswaController::class , 'save']);
    Route::post('delete', [MahasiswaController::class , 'delete']);
    Route::post('changeStatusKetua', [MahasiswaController::class , 'changeStatusKetua']);
    Route::post('saveKons', [MahasiswaController::class , 'saveKons']);
    Route::post('daftarFile', [MahasiswaController::class , 'daftarFile']);
    Route::get('showDocument', [MahasiswaController::class , 'showDocument']); // Updated to GET since redirect uses it
    Route::get('add_upload', [MahasiswaController::class , 'add_upload']);
    Route::post('upload_excel', [MahasiswaController::class , 'upload_excel']);
    Route::get('template_upload', [MahasiswaController::class , 'template_upload']);
    Route::get('template_upload_biografi', [MahasiswaController::class , 'template_upload_biografi']);
    Route::post('edit_excel', [MahasiswaController::class , 'edit_excel']);
    Route::get('add_student', [MahasiswaController::class , 'add_student']);
    Route::post('generate', [MahasiswaController::class , 'generate']);
    Route::get('pdf', [MahasiswaController::class , 'pdf']);
    Route::get('excel', [MahasiswaController::class , 'excel']);
    Route::get('pdf_ktm', [MahasiswaController::class , 'pdf_ktm']);
    
    // Ajax endpoints 
    Route::get('jsonSekolah', [MahasiswaController::class , 'jsonSekolah']);
    Route::get('jsonPT', [MahasiswaController::class , 'jsonPT']);
    Route::get('jsonNegara', [MahasiswaController::class , 'jsonNegara']);
    Route::get('changeProdiPT', [MahasiswaController::class , 'changeProdiPT']);
    Route::post('changeWilayah', [MahasiswaController::class , 'changeWilayah']);
});