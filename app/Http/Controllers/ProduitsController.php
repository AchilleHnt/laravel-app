<?php

namespace App\Http\Controllers;

use App\Models\Produits;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduitsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        $produits = Produits::all();

        return view('produits.index', compact('produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): View
    {
        $produit = Produits::findOrFail($id);
    
        $user = $produit->users;
    

        return view('produits.show', compact('produit','user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
