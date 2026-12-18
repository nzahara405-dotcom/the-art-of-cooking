<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    // Menampilkan seluruh resep
    public function index()
    {
        $recipes = Recipe::with(['ingredients', 'steps'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data resep berhasil diambil.',
            'data' => $recipes
        ]);
    }

    // Menampilkan detail satu resep berdasarkan ID
    public function show($id)
    {
        $recipe = Recipe::with(['ingredients', 'steps'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail resep berhasil diambil.',
            'data' => $recipe
        ]);
    }

    // Menambahkan resep baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:recipes,slug',
            'origin' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'prep_time' => 'required|integer|min:0',
            'cook_time' => 'required|integer|min:0',
            'servings' => 'required|integer|min:1',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.ingredient_name' => 'required|string',
            'ingredients.*.quantity' => 'required|string',
            'steps' => 'required|array|min:1',
            'steps.*.step_number' => 'required|integer|min:1',
            'steps.*.instruction' => 'required|string',
        ]);

        return DB::transaction(function () use ($request, $validated) {
            $data = $validated;

            unset($data['ingredients'], $data['steps']);

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')
                    ->store('recipes', 'public');
            }

            $recipe = Recipe::create($data);

            $recipe->ingredients()->createMany(
                $validated['ingredients']
            );

            $recipe->steps()->createMany(
                $validated['steps']
            );

            return response()->json([
                'success' => true,
                'message' => 'Resep berhasil ditambahkan.',
                'data' => $recipe->load(['ingredients', 'steps'])
            ], 201);
        });
    }

    // Mengubah resep
    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:recipes,slug,' . $id,
            'origin' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'image' => 'nullable|image|max:2048',
            'prep_time' => 'sometimes|required|integer|min:0',
            'cook_time' => 'sometimes|required|integer|min:0',
            'servings' => 'sometimes|required|integer|min:1',
            'ingredients' => 'sometimes|required|array|min:1',
            'ingredients.*.ingredient_name' => 'required|string',
            'ingredients.*.quantity' => 'required|string',
            'steps' => 'sometimes|required|array|min:1',
            'steps.*.step_number' => 'required|integer|min:1',
            'steps.*.instruction' => 'required|string',
        ]);

        return DB::transaction(function () use ($request, $recipe, $validated) {
            $data = $validated;

            unset($data['ingredients'], $data['steps']);

            if ($request->hasFile('image')) {
                if ($recipe->image) {
                    Storage::disk('public')->delete($recipe->image);
                }

                $data['image'] = $request->file('image')
                    ->store('recipes', 'public');
            }

            $recipe->update($data);

            if (isset($validated['ingredients'])) {
                $recipe->ingredients()->delete();
                $recipe->ingredients()->createMany(
                    $validated['ingredients']
                );
            }

            if (isset($validated['steps'])) {
                $recipe->steps()->delete();
                $recipe->steps()->createMany(
                    $validated['steps']
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Resep berhasil diperbarui.',
                'data' => $recipe->fresh()->load(['ingredients', 'steps'])
            ]);
        });
    }

    // Menghapus resep
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);

        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }

        $recipe->delete();

        return response()->json([
            'success' => true,
            'message' => 'Resep berhasil dihapus.'
        ]);
    }
}