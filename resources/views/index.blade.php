<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef2f7;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
        }

        th {
            background: linear-gradient(45deg, #1abc9c, #16a085);
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e8f0fe;
        }

        a.button {
            display: inline-block;
            padding: 8px 14px;
            margin: 2px;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        a.button.edit {
            background-color: #3498db;
        }

        a.button.edit:hover {
            background-color: #217dbb;
        }

        button.delete {
            padding: 8px 14px;
            margin: 2px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        button.delete:hover {
            background-color: #c0392b;
        }

        a.add-new {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: linear-gradient(45deg, #1abc9c, #16a085);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        a.add-new:hover {
            background: linear-gradient(45deg, #16a085, #138f76);
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .logout-container {
    position: absolute;
    top: 20px;
    right: 20px;
}

.logout-btn {
    padding: 10px 18px;
    background: linear-gradient(45deg, #e74c3c, #c0392b);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
}

.logout-btn:hover {
    background: linear-gradient(45deg, #c0392b, #a93226);
}
.pagination {
    margin: 25px 0;
    text-align: center;
}

.pagination a, 
.pagination span {
    display: inline-block;
    margin: 0 5px;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.pagination a {
    background: #1abc9c;
    color: white;
}

.pagination a:hover {
    background: #16a085;
}

.pagination .active {
    background: #3498db;
    color: white;
}

.pagination .disabled {
    background: #ccc;
    color: #666;
    cursor: not-allowed;
}
.search-container {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
}

.search-container input[type="text"] {
    width: 300px;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px 0 0 6px;
    outline: none;
    font-size: 14px;
}

.search-container button {
    padding: 10px 16px;
    border: none;
    background-color: #1abc9c;
    color: white;
    font-weight: bold;
    border-radius: 0 6px 6px 0;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-container button:hover {
    background-color: #16a085;
}

    </style>
</head>
<body>

<div class="logout-container">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<h1>Product List</h1>
<div class="search-container">
    <form action="{{ route('index') }}" method="GET">
        <input type="text" name="search" placeholder="Search products by name..." value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>
</div>

<table>
    <tr>
        <th>SL.NO</th>
        <th>Name</th>
        <th>$ Price</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    @if(isset($products) && $products->count() > 0)
        @foreach($products as $product)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $product->name }}</td>
            <td>$ {{ $product->price }}</td>
            <td>{{ $product->description }}</td>
            <td>
<a href="{{ route('product.edit', $product->id) }}" class="button edit">Edit</a>

                <form action="{{ route('product.delete', $product->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this product?');" class="delete">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    @else
        <tr>
            <td colspan="5" style="text-align:center; padding: 20px;">No products found.</td>
        </tr>
    @endif
</table>

<a href="{{ route('product.add') }}" class="add-new">+ Add New Product</a>
@if ($products->hasPages())
    <div class="pagination">
        {{-- Previous Page Link --}}
        @if ($products->onFirstPage())
            <span class="disabled">« Prev</span>
        @else
            <a href="{{ $products->previousPageUrl() }}">« Prev</a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
            @if ($page == $products->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($products->hasMorePages())
            <a href="{{ $products->nextPageUrl() }}">Next »</a>
        @else
            <span class="disabled">Next »</span>
        @endif
    </div>
@endif

</body>
</html>
