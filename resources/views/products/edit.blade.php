
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | B-REST POS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #253047;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h1 {
            color: #172554;
            margin-top: 0;
        }

        .subtitle {
            color: #7b8498;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
            margin-left: 8px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    @include('partials.home-button')

<div class="container">

    <div class="card">

        <h1>Edit Product</h1>

        <p class="subtitle">
            Update product information in your B-REST inventory.
        </p>

        <form method="POST"
              action="{{ url('/products/' . $product->id) }}">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Product Name</label>
                <input type="text"
                       name="name"
                       value="{{ $product->name }}"
                       required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text"
                       name="category"
                       value="{{ $product->category }}"
                       required>
            </div>

            <div class="form-group">
                <label>Cost Price (₦)</label>
                <input type="number"
                       name="cost_price"
                       value="{{ $product->cost_price }}"
                       min="0"
                       step="0.01"
                       required>
            </div>

            <div class="form-group">
                <label>Selling Price (₦)</label>
                <input type="number"
                       name="selling_price"
                       value="{{ $product->selling_price }}"
                       min="0"
                       step="0.01"
                       required>
            </div>

            <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number"
                       name="stock_quantity"
                       value="{{ $product->stock_quantity }}"
                       min="0"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Product
            </button>

            <a href="{{ url('/products') }}" class="btn btn-back">
                Back to Products
            </a>

        </form>

    </div>

</div>

</body>
</html>

