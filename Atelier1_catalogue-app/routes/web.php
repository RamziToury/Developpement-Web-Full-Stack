<?php

use App\Http\Controllers\CatalogueController;
use Illuminate\Support\Facades\Route;

// Premières routes simples (section 6)
Route::get('/bonjour', function () {
    return 'Bonjour les etudiants 3IIR !';
});

Route::get('/formation', function () {
    return 'Formation Ingénieur 3IIR – HESTIM';
});

// Routes du catalogue
Route::get(
    '/',
    [CatalogueController::class, 'accueil']
)->name('accueil');

Route::get(
    '/produits',
    [CatalogueController::class, 'produits']
)->name('produits.index');

Route::get(
    '/produits/{id}',
    [CatalogueController::class, 'detail']
)->whereNumber('id')
    ->name('produits.detail');

Route::get(
    '/apropos',
    [CatalogueController::class, 'apropos']
)->name('apropos');
