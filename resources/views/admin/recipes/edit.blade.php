
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Recipe | The Art of Cooking</title>

    <style>
        body {
            margin: 0;
            background: #faf4ef;
            color: #332622;
            font-family: Georgia, serif;
        }

        nav {
            background: #fffaf6;
            padding: 22px 7%;
            border-bottom: 1px solid #eadbd4;
        }

        nav span { color: #a43e51; }

        .container {
            max-width: 900px;
            margin: auto;
            padding: 45px 20px;
        }

        .container h1 {
            font-size: 32px;
        }

        .error-box {
            background: #fce8e6;
            color: #a42318;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<nav>
    <h2>The Art of <span>Cooking.</span></h2>
</nav>

<div class="container">

    <a href="{{ route('admin.recipes.index') }}"
       style="color:#a43e51; text-decoration:none;">
        ← Back to Recipes
    </a>

    <h1>Edit Recipe</h1>
    <p>Update information for {{ $recipe->name }}.</p>

    @if ($errors->any())
        <div class="error-box">
            <strong>Please check the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.recipes.update', $recipe->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        @include('admin.recipes._form')

    </form>

</div>

</body>
</html>
