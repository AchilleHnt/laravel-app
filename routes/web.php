<?php

use App\Models\Produits;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
})->name('homepage');

Route::view('/projects', 'projects')->name('projects');

Route::get('/recipes', function () {

    $recipes = Recipe::all();

    return view('recipes.index', compact('recipes'));

})->name('recipes.index');

Route::get('recipes/{id}', function (int $id) {

    // $recipe = Recipe::find($id)->withCasts(['ingredients' => "array"])->first();
    $recipe = Recipe::with('ingredients')->findOrFail($id);

    $user = Recipe::find($id)->user;


    return view('recipes.show', compact('recipe','user'));

})->name('recipes.show');

Route::get('/produits', function () {

    $produits = Produits::all();

    return view('produits.index', compact('produits'));

})->name('produits.index');

Route::get('/produits/{id}', function (int $id) {
    $produit = Produits::findOrFail($id);
    
    $user = $produit->users;
    

    return view('produits.show', compact('produit','user'));

})->name('produits.show');

Route::get('/users', function () {

    $users = User::all();

    return view('users.index', compact('users'));

})->name('users.index');

// Route::get('/users/{$id}', function (int $id) {

//     $user = User::findOrFail($id);

//     dd($user);

//     return view('users.show', compact('user'));

// })->name('users.show');

// Route::get('/attach', function () {
//     $ingredients = [
//         1 => ['name' => 'Oeufs', 'recipe_id' => 1],
//         2 => ['name' => 'Spaghetti', 'recipe_id' => 1],
//         3 => ['name' => 'Viande hachée', 'recipe_id' => 2],
//         4 => ['name' => 'Sauce tomate', 'recipe_id' => 2],
//         5 => ['name' => 'Laitue', 'recipe_id' => 3],
//         6 => ['name' => 'Poulet grillé', 'recipe_id' => 3],
//         7 => ['name' => 'Croûtons', 'recipe_id' => 3],
//     ];

//     // foreach ($ingredients as $i) {
//     //     dd($ingredients);
//     // }

//     // 
    

// })->name('attach');
