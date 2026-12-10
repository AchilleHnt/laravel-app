<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProduitsController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'homePage'])->name('homepage');

Route::get('/projects', [ProjectsController::class, 'projectsHome'])->name('projects');

Route::get('/recipes', [RecipeController::class,'index'])->name('recipes.index');

Route::get('recipes/{id}', [RecipeController::class,'show'])->name('recipes.show');

Route::get('/produits', [ProduitsController::class, 'index'])->name('produits.index');

Route::get('/produits/{id}',[ProduitsController::class, 'show'])->name('produits.show');

Route::get('/users',[UserController::class, 'index'])->name('users.index');

Route::get('/users/{id}',[UserController::class, 'show'])->name('users.show');


