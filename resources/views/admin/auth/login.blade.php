
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | The Art of Cooking</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Georgia, serif;
            background: #f5e8e2;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-card {
            background: #fffaf6;
            width: 100%;
            max-width: 420px;
            padding: 45px;
            border: 1px solid #e8d8d0;
        }

        h1 {
            color: #332622;
            text-align: center;
            font-size: 30px;
        }

        h1 span {
            color: #a43e51;
        }

        p {
            text-align: center;
            color: #857a75;
            font-family: Arial, sans-serif;
        }

        label {
            display: block;
            margin-top: 22px;
            color: #493a35;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: 1px solid #ddc9c0;
            background: white;
        }

        button {
            width: 100%;
            margin-top: 28px;
            padding: 14px;
            background: #a43e51;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #873344;
        }

        .error {
            color: #b42318;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #a43e51;
            text-decoration: none;
            font-family: Arial, sans-serif;
        }
    </style>
</head>

<body>

<div class="login-card">

    <h1>The Art of <span>Cooking.</span></h1>

    <p>Administrator Login</p>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf

        <label>Email Admin</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Enter your password" required>

        <button type="submit">Login to Dashboard</button>
    </form>

    <a href="{{ route('recipes.index') }}" class="back">
        ← Back to Website
    </a>

</div>

</body>
</html>