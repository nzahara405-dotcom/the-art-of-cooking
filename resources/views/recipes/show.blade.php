
@extends('layouts.app')

@section('title', $recipe->name)

@section('content')

<section class="detail-hero">

    <a href="{{ route('recipes.index') }}" class="back-link">
        ← Back to Recipes
    </a>

    <div class="detail-heading">
        <p class="eyebrow">{{ $recipe->origin }}</p>

        <h1>{{ $recipe->name }}</h1>

        <p>{{ $recipe->description }}</p>
    </div>

    <div class="detail-image">

        @if ($recipe->image)
            <img
                src="{{ asset('images/recipes/' . $recipe->image) }}"
                alt="{{ $recipe->name }}"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >
        @endif

        <div class="image-placeholder"
             style="{{ $recipe->image ? 'display:none;' : '' }}">
            {{ $recipe->name }}
        </div>

    </div>

</section>

<section class="recipe-meta">

    <div>
        <span>PREPARATION</span>
        <strong>{{ $recipe->prep_time }} minutes</strong>
    </div>

    <div>
        <span>COOKING TIME</span>
        <strong>{{ $recipe->cook_time }} minutes</strong>
    </div>

    <div>
        <span>SERVINGS</span>
        <strong>{{ $recipe->servings }} people</strong>
    </div>

</section>

<section class="detail-content">

    <div class="ingredients">

        <p class="eyebrow">WHAT YOU NEED</p>
        <h2>Ingredients</h2>

        <ul>
            @forelse ($recipe->ingredients as $ingredient)
                <li>
                    <span>{{ $ingredient->ingredient_name }}</span>
                    <strong>{{ $ingredient->quantity }}</strong>
                </li>
            @empty
                <li>Ingredients belum tersedia.</li>
            @endforelse
        </ul>

    </div>

    <div class="instructions">

        <p class="eyebrow">LET'S START COOKING</p>
        <h2>Cooking Instructions</h2>

        @forelse ($recipe->steps as $step)

            <div class="step-card">

                <div class="step-number">
                    {{ $step->step_number }}
                </div>

                <div>
                    <h3>Step {{ $step->step_number }}</h3>
                    <p>{{ $step->instruction }}</p>
                </div>

            </div>

        @empty
            <p>Langkah memasak belum tersedia.</p>
        @endforelse

    </div>

</section>

<div class="back-bottom">
    <a href="{{ route('recipes.index') }}" class="btn-primary">
        Explore Other Recipes
    </a>
</div>

@endsection
