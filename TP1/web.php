<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogueController;

Route::get('/', [CatalogueController::class, 'accueil'])->name('accueil');
Route::get('/produits', [CatalogueController::class, 'produits'])->name('produits.index');
Route::get('/produits/{id}', [CatalogueController::class, 'detail'])
    ->whereNumber('id')
    ->name('produits.detail');
Route::get('/apropos', [CatalogueController::class, 'apropos'])->name('apropos');