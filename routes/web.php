<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques du site ONFP
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/inscription', [HomeController::class, 'inscription'])->name('inscription');
Route::get('/a-propos', [HomeController::class, 'apropos'])->name('a-propos');
Route::get('/poles-regionaux', [HomeController::class, 'polesregionaux'])->name('poles-regionaux');
Route::get('/missions', [HomeController::class, 'missions'])->name('missions');
Route::get('/documentation', [HomeController::class, 'documentation'])->name('documentation');
Route::get('/actualites', [HomeController::class, 'actualites'])->name('actualites');
Route::get('/operateurs', [HomeController::class, 'operateurs'])->name('operateurs');
Route::get('/formations', [HomeController::class, 'formations'])->name('formations');
Route::get('/marches-publics', [HomeController::class, 'marchespublics'])->name('marches-publics');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/certification', [HomeController::class, 'certification'])->name('certification');
Route::get('/entreprises', [HomeController::class, 'entreprises'])->name('entreprises');
Route::get('/mentions-legales', [HomeController::class, 'mentionslegales'])->name('mentions-legales');
Route::get('/plan-du-site', [HomeController::class, 'plandusite'])->name('plan-du-site');


/*
|--------------------------------------------------------------------------
| Tableau de bord
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})
    ->middleware(['auth', 'verified', 'can:articles.view'])
    ->name('admin.dashboard');

Route::get('/admin', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'can:articles.view'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Gestion des articles
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'can:articles.view'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('articles', [ArticleController::class, 'index'])
            ->name('articles.index');

        Route::middleware('can:articles.create')->group(function () {

            Route::get('articles/create', [ArticleController::class, 'create'])
                ->name('articles.create');

            Route::post('articles', [ArticleController::class, 'store'])
                ->name('articles.store');
        });
    });


/*
|--------------------------------------------------------------------------
| Gestion des utilisateurs
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'can:users.manage'])
    ->prefix('admin/users')
    ->name('admin.users.')
    ->controller(UserController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{user}/edit', 'edit')->name('edit');
        Route::put('/{user}', 'update')->name('update');
        Route::delete('/{user}', 'destroy')->name('destroy');
        Route::post('/{user}/resend-password-link', 'resendPasswordLink')
            ->name('resend-password-link');
    });


/*
|--------------------------------------------------------------------------
| Profil utilisateur
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


require __DIR__.'/auth.php';
