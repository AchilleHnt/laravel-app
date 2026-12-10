<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index() : View
    {
        $recipes = Recipe::all();

        return view('recipes.index', compact('recipes'));
    }

    public function show(int $id) : View
    {
        // $recipe = Recipe::find($id)->withCasts(['ingredients' => "array"])->first();
        $recipe = Recipe::with('ingredients')->findOrFail($id);

        $user = Recipe::find($id)->user;


        return view('recipes.show', compact('recipe','user'));
    }
}
