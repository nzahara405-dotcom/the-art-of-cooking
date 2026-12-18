
@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">WELCOME TO OUR COOKBOOK</p>

        <h1>
            Discover the Art<br>
            of <span>Cooking.</span>
        </h1>

        <p class="hero-description">
            Explore traditional Indonesian dishes, discover
            their stories, and learn how to create them.
        </p>

        <a href="#recipes" class="btn-primary">
            Explore Recipes
        </a>
    </div>

    <div class="hero-decoration">
        <span>COOK</span>
        <span>WITH</span>
        <span>LOVE.</span>
    </div>
</section>

<section class="intro" id="about">
    <p class="eyebrow">ABOUT THE COOKBOOK</p>
    <h2>Every Dish Has a Story.</h2>

    <p>
        The Art of Cooking is a digital cookbook that introduces
        Indonesian traditional food through its ingredients,
        cooking process, and cultural background.
    </p>
</section>

<section class="recipes-section" id="recipes">

    <div class="section-heading">
        <div>
            <p class="eyebrow">OUR COLLECTION</p>
            <h2>Explore Our Recipes</h2>
        </div>

        <p>Discover delicious dishes from across Indonesia.</p>
    </div>

    <div class="recipe-grid">

        @forelse ($recipes as $recipe)

            <article class="recipe-card">

                <a href="{{ route('recipes.show', $recipe->slug) }}"
                   class="recipe-image">

                    @if ($recipe->image)
                        <img
                            src="{{ asset('images/recipes/' . $recipe->image) }}"
                            alt="{{ $recipe->name }}"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                    @endif

                    <div class="image-placeholder"
                         style="{{ $recipe->image ? 'display:none;' : '' }}">
                        <span>{{ $recipe->name }}</span>
                    </div>

                </a>

                <div class="recipe-info">

                    <p class="recipe-origin">
                        {{ $recipe->origin }}
                    </p>

                    <h3>{{ $recipe->name }}</h3>

                    <p class="recipe-description">
                        {{ Str::limit($recipe->description, 100) }}
                    </p>

                    <a href="{{ route('recipes.show', $recipe->slug) }}"
                       class="read-more">
                        Discover Recipe →
                    </a>

                </div>

            </article>

        @empty

            <p>Belum ada resep yang tersedia.</p>

        @endforelse

    </div>

</section>

@endsection
