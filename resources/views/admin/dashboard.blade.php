
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | The Art of Cooking</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Georgia, serif;
            background: #faf4ef;
            color: #332622;
        }

        nav {
            background: #fffaf6;
            padding: 22px 7%;
            border-bottom: 1px solid #eadbd4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            margin: 0;
        }

        nav span {
            color: #a43e51;
        }

        .container {
            padding: 60px 8%;
        }

        .welcome {
            background: #f4e5df;
            padding: 40px;
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 36px;
            margin-top: 0;
        }

        .logout {
            background: #a43e51;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .menu-item {
            background: white;
            padding: 30px;
            border: 1px solid #eadbd4;
        }

        .menu-item h3 {
            color: #a43e51;
        }
    </style>
</head>

<body>

<nav>
    <h2>The Art of <span>Cooking.</span></h2>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="logout" type="submit">Logout</button>
    </form>
</nav>

<div class="container">

    <section class="welcome">
        <h1>Welcome, {{ Auth::user()->name }}!</h1>

        <p>
            Welcome to The Art of Cooking Administrator Dashboard.
            Manage your traditional Indonesian recipes here.
        </p>
    </section>

    <div class="menu">

        <a href="{{ route('admin.recipes.index') }}"
   style="text-decoration:none; color:inherit; display:block;">

    <div class="menu-item">
        <h3>Recipe Management</h3>
        <p>Manage all Indonesian food recipes.</p>
        <p style="color:#a43e51; font-size:13px;">
            Manage Recipes →
        </p>
    </div>

</a>

        <div class="menu-item">
            <h3>Website Content</h3>
            <p>Keep your cookbook information updated.</p>
        </div>

        <div class="menu-item">
            <h3>Administrator</h3>
            <p>Logged in as {{ Auth::user()->email }}</p>
        </div>

    </div>

</div>

</body>
</html>
