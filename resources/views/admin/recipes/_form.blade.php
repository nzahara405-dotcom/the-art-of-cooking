
<style>
    .form-section {
        background: white;
        border: 1px solid #eadbd4;
        padding: 25px;
        margin-bottom: 22px;
    }

    .form-section h2 {
        color: #a43e51;
        font-size: 21px;
        margin-top: 0;
    }

    .field {
        margin-bottom: 18px;
    }

    .field label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    .field input,
    .field textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddc9c0;
        font-family: Arial, sans-serif;
    }

    .field textarea {
        min-height: 110px;
        resize: vertical;
    }

    .field input:focus,
    .field textarea:focus {
        outline: 1px solid #a43e51;
    }

    .two-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .dynamic-item {
        border: 1px solid #eadbd4;
        background: #fffaf6;
        padding: 15px;
        margin-bottom: 12px;
    }

    .remove-btn {
        background: #a43e51;
        color: white;
        border: 0;
        padding: 9px 13px;
        cursor: pointer;
    }

    .add-btn {
        background: #f4e5df;
        color: #873344;
        border: 0;
        padding: 11px 15px;
        cursor: pointer;
        font-weight: bold;
    }

    .save-btn {
        background: #a43e51;
        color: white;
        border: 0;
        padding: 15px 25px;
        cursor: pointer;
        font-size: 15px;
    }

    .error-text {
        color: #b42318;
        font-size: 13px;
    }

    @media(max-width: 600px) {
        .two-columns {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $ingredients = old(
        'ingredients',
        isset($recipe)
            ? $recipe->ingredients->toArray()
            : [['ingredient_name' => '', 'quantity' => '']]
    );

    $steps = old(
        'steps',
        isset($recipe)
            ? $recipe->steps->toArray()
            : [['step_number' => 1, 'instruction' => '']]
    );
@endphp

<div class="form-section">

    <h2>Basic Information</h2>

    <div class="field">
        <label>Recipe Name</label>
        <input
            type="text"
            name="name"
            id="recipe-name"
            value="{{ old('name', $recipe->name ?? '') }}"
            placeholder="Example: Rawon"
            required
        >
        @error('name') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label>Slug</label>
        <input
            type="text"
            name="slug"
            id="recipe-slug"
            value="{{ old('slug', $recipe->slug ?? '') }}"
            placeholder="Example: rawon"
            required
        >
        @error('slug') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label>Origin / Region</label>
        <input
            type="text"
            name="origin"
            value="{{ old('origin', $recipe->origin ?? '') }}"
            placeholder="Example: Jawa Timur"
            required
        >
        @error('origin') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label>Description</label>
        <textarea name="description" required>{{ old('description', $recipe->description ?? '') }}</textarea>
        @error('description') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label>Recipe Image</label>
        <input type="file" name="image" accept="image/*">

        @if (isset($recipe) && $recipe->image)
            <p>Current image: {{ $recipe->image }}</p>
            <img
                src="{{ asset('images/recipes/' . $recipe->image) }}"
                alt="Current recipe image"
                style="width:150px; margin-top:10px;"
            >
        @endif

        <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
        @error('image') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="two-columns">

        <div class="field">
            <label>Preparation Time (minutes)</label>
            <input
                type="number"
                name="prep_time"
                min="0"
                value="{{ old('prep_time', $recipe->prep_time ?? '') }}"
                required
            >
            @error('prep_time') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label>Cooking Time (minutes)</label>
            <input
                type="number"
                name="cook_time"
                min="0"
                value="{{ old('cook_time', $recipe->cook_time ?? '') }}"
                required
            >
            @error('cook_time') <p class="error-text">{{ $message }}</p> @enderror
        </div>

    </div>

    <div class="field">
        <label>Servings</label>
        <input
            type="number"
            name="servings"
            min="1"
            value="{{ old('servings', $recipe->servings ?? '') }}"
            required
        >
        @error('servings') <p class="error-text">{{ $message }}</p> @enderror
    </div>

</div>

<div class="form-section">

    <h2>Recipe Ingredients</h2>

    <div id="ingredients-container">

        @foreach ($ingredients as $index => $ingredient)

            <div class="dynamic-item ingredient-item">

                <div class="field">
                    <label>Ingredient Name</label>
                    <input
                        type="text"
                        name="ingredients[{{ $index }}][ingredient_name]"
                        value="{{ $ingredient['ingredient_name'] ?? '' }}"
                        required
                    >
                </div>

                <div class="field">
                    <label>Quantity</label>
                    <input
                        type="text"
                        name="ingredients[{{ $index }}][quantity]"
                        value="{{ $ingredient['quantity'] ?? '' }}"
                        placeholder="Example: 500 gram"
                        required
                    >
                </div>

                <button type="button" class="remove-btn"
                        onclick="this.closest('.ingredient-item').remove()">
                    Remove Ingredient
                </button>

            </div>

        @endforeach

    </div>

    <button type="button" class="add-btn" onclick="addIngredient()">
        + Add Ingredient
    </button>

    @error('ingredients') <p class="error-text">{{ $message }}</p> @enderror
</div>

<div class="form-section">

    <h2>Cooking Steps</h2>

    <div id="steps-container">

        @foreach ($steps as $index => $step)

            <div class="dynamic-item step-item">

                <div class="field">
                    <label>Step Number</label>
                    <input
                        type="number"
                        name="steps[{{ $index }}][step_number]"
                        value="{{ $step['step_number'] ?? $index + 1 }}"
                        min="1"
                        required
                    >
                </div>

                <div class="field">
                    <label>Instruction</label>
                    <textarea
                        name="steps[{{ $index }}][instruction]"
                        required>{{ $step['instruction'] ?? '' }}</textarea>
                </div>

                <button type="button" class="remove-btn"
                        onclick="this.closest('.step-item').remove()">
                    Remove Step
                </button>

            </div>

        @endforeach

    </div>

    <button type="button" class="add-btn" onclick="addStep()">
        + Add Cooking Step
    </button>

    @error('steps') <p class="error-text">{{ $message }}</p> @enderror
</div>

<button type="submit" class="save-btn">
    Save Recipe
</button>

<a href="{{ route('admin.recipes.index') }}"
   style="margin-left:15px; color:#a43e51;">
    Cancel
</a>

<script>
    let ingredientIndex = {{ count($ingredients) }};
    let stepIndex = {{ count($steps) }};

    function addIngredient() {
        const container = document.getElementById('ingredients-container');

        const html = `
            <div class="dynamic-item ingredient-item">

                <div class="field">
                    <label>Ingredient Name</label>
                    <input
                        type="text"
                        name="ingredients[${ingredientIndex}][ingredient_name]"
                        required
                    >
                </div>

                <div class="field">
                    <label>Quantity</label>
                    <input
                        type="text"
                        name="ingredients[${ingredientIndex}][quantity]"
                        placeholder="Example: 500 gram"
                        required
                    >
                </div>

                <button type="button" class="remove-btn"
                    onclick="this.closest('.ingredient-item').remove()">
                    Remove Ingredient
                </button>

            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
        ingredientIndex++;
    }

    function addStep() {
        const container = document.getElementById('steps-container');

        const number = stepIndex + 1;

        const html = `
            <div class="dynamic-item step-item">

                <div class="field">
                    <label>Step Number</label>
                    <input
                        type="number"
                        name="steps[${stepIndex}][step_number]"
                        value="${number}"
                        min="1"
                        required
                    >
                </div>

                <div class="field">
                    <label>Instruction</label>
                    <textarea
                        name="steps[${stepIndex}][instruction]"
                        required
                    ></textarea>
                </div>

                <button type="button" class="remove-btn"
                    onclick="this.closest('.step-item').remove()">
                    Remove Step
                </button>

            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
        stepIndex++;
    }

    // Membuat slug otomatis dari nama resep saat menambah resep baru
    const nameInput = document.getElementById('recipe-name');
    const slugInput = document.getElementById('recipe-slug');

    let originalSlug = slugInput.value;

    if (!originalSlug) {
        nameInput.addEventListener('input', function () {
            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });
    }
</script>
