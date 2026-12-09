<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;

Route::get('/', [ProfilController::class, 'dashboard']);

Route::get('/guru', [ProfilController::class, 'guru']);

Route::get('/profil', [ProfilController::class, 'profil']);