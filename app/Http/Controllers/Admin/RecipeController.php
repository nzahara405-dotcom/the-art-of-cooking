<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    // READ: Menampilkan semua resep
    public function index()
    {
        $recipes = Recipe::with(['ingredients', 'steps'])
            ->latest()
            ->paginate(10);

        return view('admin.recipes.index', compact('recipes'));
    }

    // Menampilkan form tambah resep
    public function create()
    {
        return view('admin.recipes.create');
    }

    // CREATE: Menyimpan resep baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:recipes,slug',
            'origin' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'prep_time' => 'required|integer|min:0',
            'cook_time' => 'required|integer|min:0',
            'servings' => 'required|integer|min:1',

            'ingredients' => 'required|array|min:1',
            'ingredients.*.ingredient_name' => 'required|string|max:255',
            'ingredients.*.quantity' => 'required|string|max:255',

            'steps' => 'required|array|min:1',
            'steps.*.step_number' => 'required|integer|min:1',
            'steps.*.instruction' => 'required|string',
        ]);

        DB::transaction(function () use ($request, $validated) {

            // Upload foto resep
            $imageName = null;

            if ($request->hasFile('image')) {
                $image = $request->file('image');

                $imageName = Str::uuid() . '.' . $image->extension();

                $image->move(
                    public_path('images/recipes'),
                    $imageName
                );
            }

            // Simpan data utama resep
            $recipe = Recipe::create([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'origin' => $validated['origin'],
                'description' => $validated['description'],
                'image' => $imageName,
                'prep_time' => $validated['prep_time'],
                'cook_time' => $validated['cook_time'],
                'servings' => $validated['servings'],
            ]);

            // Simpan bahan-bahan
            foreach ($validated['ingredients'] as $ingredient) {
                $recipe->ingredients()->create($ingredient);
            }

            // Simpan langkah memasak
            foreach ($validated['steps'] as $step) {
                $recipe->steps()->create($step);
            }
        });

        return redirect()
            ->route('admin.recipes.index')
            ->with('success', 'Resep berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'steps']);

        return view('admin.recipes.edit', compact('recipe'));
    }

    // UPDATE: Memperbarui resep
    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:recipes,slug,' . $recipe->id,
            'origin' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'prep_time' => 'required|integer|min:0',
            'cook_time' => 'required|integer|min:0',
            'servings' => 'required|integer|min:1',

            'ingredients' => 'required|array|min:1',
            'ingredients.*.ingredient_name' => 'required|string|max:255',
            'ingredients.*.quantity' => 'required|string|max:255',

            'steps' => 'required|array|min:1',
            'steps.*.step_number' => 'required|integer|min:1',
            'steps.*.instruction' => 'required|string',
        ]);

        DB::transaction(function () use ($request, $validated, $recipe) {

            $imageName = $recipe->image;

            // Jika admin mengunggah foto baru
            if ($request->hasFile('image')) {

                $oldImage = $recipe->image;

                $image = $request->file('image');

                $imageName = Str::uuid() . '.' . $image->extension();

                $image->move(
                    public_path('images/recipes'),
                    $imageName
                );

                // Hapus foto lama jika file-nya tersedia
                if ($oldImage) {
                    $oldPath = public_path('images/recipes/' . $oldImage);

                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }
            }

            // Perbarui data utama
            $recipe->update([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'origin' => $validated['origin'],
                'description' => $validated['description'],
                'image' => $imageName,
                'prep_time' => $validated['prep_time'],
                'cook_time' => $validated['cook_time'],
                'servings' => $validated['servings'],
            ]);

            // Perbarui bahan
            $recipe->ingredients()->delete();

            foreach ($validated['ingredients'] as $ingredient) {
                $recipe->ingredients()->create($ingredient);
            }

            // Perbarui langkah memasak
            $recipe->steps()->delete();

            foreach ($validated['steps'] as $step) {
                $recipe->steps()->create($step);
            }
        });

        return redirect()
            ->route('admin.recipes.index')
            ->with('success', 'Resep berhasil diperbarui!');
    }

    // DELETE: Menghapus resep
    public function destroy(Recipe $recipe)
    {
        $image = $recipe->image;

        DB::transaction(function () use ($recipe) {
            $recipe->delete();
        });

        // Hapus foto resep jika tersedia
        if ($image) {
            $imagePath = public_path('images/recipes/' . $image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        return redirect()
            ->route('admin.recipes.index')
            ->with('success', 'Resep berhasil dihapus!');
    }
}