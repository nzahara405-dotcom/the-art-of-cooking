
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | The Art of Cooking</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="navbar">
        <a href="{{ route('recipes.index') }}" class="logo">
            The Art of <span>Cooking.</span>
        </a>

        <nav>
    <a href="{{ route('recipes.index') }}">Home</a>

    <a href="{{ route('recipes.index') }}#recipes">Recipes</a>

    <a href="{{ route('recipes.index') }}#about">About</a>

    @guest
        <a href="{{ route('login') }}" class="admin-login">
            Admin Login
        </a>
    @endguest

    @auth
        <a href="{{ route('admin.dashboard') }}" class="admin-login">
            Admin Dashboard
        </a>
    @endauth
</nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <h3>The Art of Cooking.</h3>
        <p>Discover the art, culture, and stories behind every dish.</p>
        <p>© {{ date('Y') }} The Art of Cooking. All rights reserved.</p>
    </footer>

</body>
</html>
