<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FournitureController;
use App\Http\Controllers\MaterielController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\BesoinController;
use App\Http\Controllers\ConsommationController;
use App\Http\Controllers\BonEntreeController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TestController;

/*
|--------------------------------------------------------------------------
| INSEPS – Gestion des Fournitures et Matériels
|--------------------------------------------------------------------------
*/

// ── Page d'accueil / portail de connexion ────────────────────────────────
Route::get('/', [AuthController::class, 'index'])->name('home');
// Route::get('/users', [UserController::class, 'index']);
// ── Authentification ──────────────────────────────────────────────────────
Route::get('/login/{role}',  [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login/{role}', [AuthController::class, 'login'])->name('login');
Route::post('/logout',       [AuthController::class, 'logout'])->name('logout')->middleware('auth');
// Route::get('/test', [TestController::class, 'index']);
// ── Ressources protégées ──────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Stock Fournitures
    Route::resource('fournitures', FournitureController::class);

    // Stock Matériels
    Route::resource('materiels', MaterielController::class);

    // Fournisseurs
    Route::resource('fournisseurs', FournisseurController::class);

    // Expressions de Besoins
    Route::resource('besoins', BesoinController::class);

    // Consommations (remises / reprises)
    Route::resource('consommations', ConsommationController::class);

    // Bons d'Entrée
    Route::resource('bons-entrees', BonEntreeController::class);

    // Demandes de matières
    Route::resource('demandes', DemandeController::class);

    // Gestion des utilisateurs (admin & directeur)
    Route::resource('personnels', UserController::class);
});
