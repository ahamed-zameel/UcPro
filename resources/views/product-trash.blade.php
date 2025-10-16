<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trash - Deleted Products</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        /* Alert Styles */
        .alert {
            width: 80%;
            margin: 10px auto;
            padding: 15px 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Table Styles */
        table {
            width: 90%;
            margin: 0 auto 30px auto;
            border-collapse: collapse;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: center;
        }

        table th {
            background-color: #007bff;
            color: #fff;
            text-transform: uppercase;
            font-size: 14px;
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table tr:hover {
            background-color: #e0f7fa;
        }

        /* Button Styles */
        .edit, .delete {
            padding: 7px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            margin: 2px;
            transition: all 0.3s ease;
        }

        .edit {
            background-color: #28a745;
            color: #fff;
        }

        .edit:hover {
            background-color: #218838;
        }

        .delete {
            background-color: #dc3545;
            color: #fff;
        }

        .delete:hover {
            background-color: #c82333;
        }

        /* Pagination Styles */
        .pagination {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 3px;
            border-radius: 5px;
            border: 1px solid #007bff;
            text-decoration: none;
            color: #007bff;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background-color: #007bff;
            color: #fff;
        }

        .pagination .active {
            background-color: #007bff;
            color: #fff;
            border: 1px solid #007bff;
        }

        .pagination .disabled {
            color: #6c757d;
            border-color: #6c757d;
            pointer-events: none;
        }
    </style>
</head>
<body>

<h1>Trash - Deleted Products</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table>
    <tr>
        <th>SL.NO</th>
        <th>Name</th>
        <th>$ Price</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    @if($deletedProducts->count() > 0)
        @foreach($deletedProducts as $product)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $product->name }}</td>
            <td>$ {{ $product->price }}</td>
            <td>{{ $product->description }}</td>
            <td>
                <form action="{{ route('product.restore', $product->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    <button type="submit" class="edit">Restore</button>
                </form>

                <form action="{{ route('product.forceDelete', $product->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to permanently delete this product?');" class="delete">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    @else
        <tr>
            <td colspan="5" style="text-align:center; padding:20px;">No deleted products found.</td>
        </tr>
    @endif
</table>

@if ($deletedProducts->hasPages())
    <div class="pagination">
        @if ($deletedProducts->onFirstPage())
            <span class="disabled">« Prev</span>
        @else
            <a href="{{ $deletedProducts->previousPageUrl() }}">« Prev</a>
        @endif

        @foreach ($deletedProducts->getUrlRange(1, $deletedProducts->lastPage()) as $page => $url)
            @if ($page == $deletedProducts->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($deletedProducts->hasMorePages())
            <a href="{{ $deletedProducts->nextPageUrl() }}">Next »</a>
        @else
            <span class="disabled">Next »</span>
        @endif
    </div>
@endif

</body>
</html>
