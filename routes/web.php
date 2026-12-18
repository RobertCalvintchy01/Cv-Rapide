<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvPdfController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\LangueController;
use App\Http\Controllers\InteretController;

/*
|--------------------------------------------------------------------------
| CV utilisateur
|--------------------------------------------------------------------------
*/

Route::get('/', [CvController::class, 'show'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| CV PDF
|--------------------------------------------------------------------------
*/

Route::get('/cv/pdf', [CvPdfController::class, 'download'])
    ->name('cv.pdf');

/*
|--------------------------------------------------------------------------
| Compte utilisateur
|--------------------------------------------------------------------------
*/

Route::get('/inscription', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/inscription', [AuthController::class, 'register'])
    ->name('register.submit');

Route::get('/connexion', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/connexion', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Compte utilisateur protégé
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/mon-compte', [AuthController::class, 'account'])
        ->name('account');

    Route::get('/mon-cv', [CvController::class, 'edit'])
        ->name('cv.edit');

    Route::put('/mon-cv', [CvController::class, 'update'])
        ->name('cv.update');

    // Gestion des expériences professionnelles
    Route::resource('experiences', ExperienceController::class);

    // Gestion des formations
    Route::resource('formations', FormationController::class);

    // Gestion des compétences
    Route::resource('competences', CompetenceController::class);

    // Gestion des langues
    Route::resource('langues', LangueController::class)
        ->except(['show']);

    // Gestion des intérêts
    Route::resource('interets', InteretController::class)
        ->except(['show']);
});

/*
|--------------------------------------------------------------------------
| Administration — réservé aux administrateurs
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/messages', [MessageController::class, 'index'])
        ->name('messages.index');

    Route::post('/admin/messages/{message}/read', [MessageController::class, 'markAsRead'])
        ->name('messages.read');

    Route::delete('/admin/messages/{message}', [MessageController::class, 'destroy'])
        ->name('messages.destroy');

    Route::get('/admin/change-password', [AdminAuthController::class, 'showChangePassword'])
        ->name('admin.change-password');

    Route::post('/admin/change-password', [AdminAuthController::class, 'changePassword'])
        ->name('admin.change-password.update');

    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');
});

/*
|--------------------------------------------------------------------------
| Connexion administrateur
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

/*
|--------------------------------------------------------------------------
| Messages de contact
|--------------------------------------------------------------------------
*/

Route::post('/contact', [MessageController::class, 'store'])
    ->name('messages.store');
