
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Management | The Art of Cooking</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #faf4ef;
            color: #332622;
            font-family: Georgia, serif;
        }

        nav {
            padding: 22px 7%;
            background: #fffaf6;
            border-bottom: 1px solid #eadbd4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 { margin: 0; }
        nav span { color: #a43e51; }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 50px 25px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .top h1 { margin: 0 0 10px; }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: 0;
            background: #a43e51;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        .btn:hover { background: #873344; }

        .btn-edit { background: #a97943; }
        .btn-delete { background: #a43e51; }

        .alert {
            background: #e4f2e5;
            color: #246337;
            padding: 14px;
            margin-bottom: 20px;
        }

        .table-wrap {
            overflow-x: auto;
            background: white;
            border: 1px solid #eadbd4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            text-align: left;
            padding: 17px;
            border-bottom: 1px solid #eadbd4;
        }

        th {
            background: #f4e5df;
            color: #713642;
        }

        td { font-size: 14px; }

        .recipe-image {
            width: 75px;
            height: 60px;
            object-fit: cover;
            background: #f4e5df;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions form { margin: 0; }

        .pagination {
            padding: 20px;
            background: white;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: #a43e51;
            text-decoration: none;
        }
    </style>
</head>

<body>

<nav>
    <h2>The Art of <span>Cooking.</span></h2>
    <a href="{{ route('admin.dashboard') }}" class="btn">
        Back to Dashboard
    </a>
</nav>

<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

    <div class="top">
        <div>
            <h1>Recipe Management</h1>
            <p>Manage all traditional Indonesian recipes.</p>
        </div>

        <a href="{{ route('admin.recipes.create') }}" class="btn">
            + Add New Recipe
        </a>
    </div>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Image</th>
                    <th>Recipe Name</th>
                    <th>Origin</th>
                    <th>Ingredients</th>
                    <th>Steps</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($recipes as $index => $recipe)

                    <tr>
                        <td>{{ $recipes->firstItem() + $index }}</td>

                        <td>
                            @if ($recipe->image)
                                <img
                                    src="{{ asset('images/recipes/' . $recipe->image) }}"
                                    class="recipe-image"
                                    alt="{{ $recipe->name }}"
                                >
                            @else
                                No Image
                            @endif
                        </td>

                        <td>{{ $recipe->name }}</td>

                        <td>{{ $recipe->origin }}</td>

                        <td>{{ $recipe->ingredients->count() }}</td>

                        <td>{{ $recipe->steps->count() }}</td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ route('admin.recipes.edit', $recipe->id) }}"
                                    class="btn btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.recipes.destroy', $recipe->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus resep ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            Belum ada resep yang tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

        <div class="pagination">
            {{ $recipes->links() }}
        </div>

    </div>

</div>

</body>
</html>
