<?php

use App\Http\Controllers\BonjourController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// MVC: Model(BD) View Controller

// localhost:8000/
Route::get('/', function () {
    return view('welcome');
})->name("welcome");

// localhost:8000/bonjour
Route::get('/hello', [BonjourController::class, "bonjourVide"])
    ->name("bjr");

// use App\Http\Controllers\BonjourController;
Route::get(
    '/bonjour/{nom}',
    [BonjourController::class, "bonjourNom"]
);


// localhost:8000/bonjour/h/ali
// $ggg = h
// $nom = ali
Route::get(
    '/bonjour/{g}/{n}',
    [BonjourController::class, "bonjourGender"]
);

// localhost:8000/about
Route::get('/about-us', function () {
    return view('about');
})->name("abt");


Route::get("/users", [UserController::class, "afficherList"]);



// afficher la liste des produits dans un tableau html
Route::get('/products',[ProductsController::class,"afficherList"]);

// afficher la page détail produit
Route::get('/product/{id}',[ProductsController::class,"afficherDetail"]);

// afficher le formulaire d'ajout
Route::get('/products/create',[ProductsController::class,"create"]);
// traitement du formulaire d'ajout
Route::post('/store',[ProductsController::class,"store"]);

// afficher le formulaire de modification
Route::get('/products/edit/{id}',[ProductsController::class,"edit"]);
// traitement du formulaire de modification
Route::put('/update/{id}',[ProductsController::class,"update"]);

// supprimer un produit par id
Route::delete('/products/delete/{id}',[ProductsController::class,"supprimer"]);

// CRUD (7 routes , 7 fonctions , 4 views)
// GET : pour affichage
// POST : pour créate
// PUT : pour modification
// DELETE : pour suppression
