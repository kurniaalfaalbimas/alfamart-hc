<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\LayananHumanCapitalController;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [LayananHumanCapitalController::class, 'index'])
    ->name('home');

Route::get('/layanan/{slug}', [LayananHumanCapitalController::class, 'show'])
    ->name('layanan.detail');


/*
|--------------------------------------------------------------------------
| Login Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/login', [AdminController::class, 'authenticate'])
    ->name('admin.authenticate');


/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/

Route::middleware('admin.auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Logout
        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('logout');

        // CRUD Projects
        Route::resource('projects', AdminProjectController::class)->except(['show']);

        // CRUD Users
        Route::resource('users', AdminUserController::class)->except(['show']);

        // CRUD Layanan HC
        Route::get('/layanan', [LayananHumanCapitalController::class, 'adminIndex'])
            ->name('layanan.index');

        Route::get('/layanan/create', [LayananHumanCapitalController::class, 'create'])
            ->name('layanan.create');

        Route::post('/layanan', [LayananHumanCapitalController::class, 'store'])
            ->name('layanan.store');

        // Cetak PDF (letakkan sebelum route edit)
        Route::get('/layanan/cetak-pdf', [LayananHumanCapitalController::class, 'cetakPdf'])
            ->name('layanan.pdf');

        Route::get('/layanan/{layanan}/edit', [LayananHumanCapitalController::class, 'edit'])
            ->name('layanan.edit');

        Route::put('/layanan/{layanan}', [LayananHumanCapitalController::class, 'update'])
            ->name('layanan.update');

        Route::delete('/layanan/{layanan}', [LayananHumanCapitalController::class, 'destroy'])
            ->name('layanan.destroy');

    });
