<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>

        #pricePopup {
    display: none;
    position: fixed;
    top: 195px;
    left: 50px;
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    padding: 12px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 1000;
}
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f4f8;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 20px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        /* Form styling */
        form {
            width: 100%;
            max-width: 500px;
            background-color: #fff;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        form:hover {
            transform: translateY(-2px);
        }

        form div {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        input, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input:focus, textarea:focus {
            border-color: #007BFF;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(45deg, #1abc9c, #16a085);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: linear-gradient(45deg, #16a085, #138f76);
            transform: translateY(-2px);
        }

        /* Success message */
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        /* Link styling */
        a.view-all {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        a.view-all:hover {
            background: #217dbb;
        }
    </style>
</head>
<body>

<h1>Add Product</h1>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<form action="{{ route('product.add') }}" method="POST">
    @csrf
    <div>
        <label for="name">Product Name</label>
        <input type="text" name="name" id="name" placeholder="Enter product name" required>
    </div>
    <div>
    <label for="price">Price</label>
    <input type="text" name="price" id="price" inputmode="decimal" placeholder="Enter product price" required>
    </div>
    <div id="pricePopup">⚠️ Please enter a price, don’t enter letters.</div>
    <div>
        <label for="description">Description</label>
        <textarea name="description" id="description" placeholder="Enter product description" required></textarea>
    </div>
    <button type="submit">Save Product</button>
</form>

<a href="{{ route('index') }}" class="view-all">View All Products</a>



<script>
const priceInput = document.getElementById('price');
const pricePopup = document.getElementById('pricePopup');

function showPopup() {
    pricePopup.style.display = "block";
    setTimeout(() => {
        pricePopup.style.display = "none";
    }, 2500); // hide after 2.5 sec
}

priceInput.addEventListener('keypress', function (e) {
    const char = String.fromCharCode(e.which);
    if (!/[0-9.]/.test(char)) {
        e.preventDefault();
        showPopup();
    }
});

priceInput.addEventListener('paste', function (e) {
    const paste = (e.clipboardData || window.clipboardData).getData('text');
    if (/[^0-9.]/.test(paste)) {
        e.preventDefault();
        showPopup();
    }
});
</script>



</body>
</html>
