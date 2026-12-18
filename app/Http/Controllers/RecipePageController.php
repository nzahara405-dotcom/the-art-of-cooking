<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipePageController extends Controller
{
    // Halaman utama resep
    public function index()
    {
        $recipes = Recipe::all();

        return view('recipes.index', compact('recipes'));
    }

    // Halaman detail resep
    public function show(string $slug)
    {
        $recipe = Recipe::where('slug', $slug)->firstOrFail();

        return view('recipes.show', compact('recipe'));
    }
}
