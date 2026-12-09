<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;

Route::get('/', [ProfilController::class, 'dashboard']);

Route::get('/profil', [ProfilController::class, 'profil']);

Route::get('/guru', [ProfilController::class, 'guru']);
