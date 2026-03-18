<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarNewController;
use App\Http\Controllers\CarUsedController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\ClientController;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/connexion',   [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/connexion',  [AuthController::class, 'login']);
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/inscription',[AuthController::class, 'register']);
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('auth.admin-login');
    Route::post('/admin/login',[AuthController::class, 'adminLogin']);
});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('auth.logout');

// Voitures Neuves (public)
Route::prefix('voitures-neuves')->name('cars.')->group(function () {
    Route::get('/',                    [CarNewController::class, 'index'])->name('index');
    Route::get('/comparer',            [CarNewController::class, 'compare'])->name('compare');
    Route::get('/marque/{brand}',      [CarNewController::class, 'brand'])->name('brand');
    Route::get('/{carNew}',            [CarNewController::class, 'show'])->name('show');
});

// Occasions (listing is public, post requires auth)
Route::prefix('occasions')->name('occasions.')->group(function () {
    Route::get('/', [CarUsedController::class, 'index'])->name('index');

    Route::middleware('auth')->group(function () {
        Route::get('/deposer',        [CarUsedController::class, 'create'])->name('create');
        Route::post('/deposer',       [CarUsedController::class, 'store'])->name('store');
        Route::delete('/{carUsed}',   [CarUsedController::class, 'destroy'])->name('destroy');
    });
});

// Forum (listing is public, posting requires auth)
Route::prefix('forum')->name('forum.')->group(function () {
    Route::get('/', [ForumController::class, 'index'])->name('index');

    Route::middleware('auth')->group(function () {
        Route::post('/',                             [ForumController::class, 'store'])->name('store');
        Route::post('/{forumTopic}/commentaire',     [ForumController::class, 'comment'])->name('comment');
        Route::post('/{forumTopic}/like',            [ForumController::class, 'like'])->name('like');
        Route::delete('/{forumTopic}',               [ForumController::class, 'destroy'])->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Admin routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/',                          [DashboardController::class, 'index'])->name('dashboard');

    // Brands
    Route::get('/marques',                   [BrandController::class, 'index'])->name('brands.index');
    Route::post('/marques',                  [BrandController::class, 'store'])->name('brands.store');
    Route::put('/marques/{brand}',           [BrandController::class, 'update'])->name('brands.update');
    Route::delete('/marques/{brand}',        [BrandController::class, 'destroy'])->name('brands.destroy');

    // New vehicles
    Route::get('/vehicules',                 [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicules/ajouter',         [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicules',                [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicules/{vehicle}/edit',  [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicules/{vehicle}',       [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicules/{vehicle}',    [VehicleController::class, 'destroy'])->name('vehicles.destroy');

    // Used cars moderation
    Route::post('/occasions/{carUsed}/approuver', [VehicleController::class, 'approveUsed'])->name('used.approve');
    Route::post('/occasions/{carUsed}/refuser',   [VehicleController::class, 'rejectUsed'])->name('used.reject');

    // Clients
    Route::get('/clients',                   [ClientController::class, 'index'])->name('clients.index');
    Route::post('/clients/{client}/statut',  [ClientController::class, 'toggleStatus'])->name('clients.toggle');
});
