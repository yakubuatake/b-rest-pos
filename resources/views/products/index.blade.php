
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | B-REST POS</title>

    @php
        $productPageSetting = \App\Models\Setting::first();

        $currentTheme = $productPageSetting?->theme ?? 'green';
        $currency = $productPageSetting?->currency ?? 'NGN';
        $lowStockThreshold = $productPageSetting?->low_stock_threshold ?? 5;

        $currencySymbols = [
            'NGN' => '₦',
            'USD' => '$',
            'GBP' => '£',
            'EUR' => '€',
        ];

        $currencySymbol = $currencySymbols[$currency] ?? '₦';
    @endphp

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --primary: #16a34a;
            --primary-hover: #15803d;
            --primary-light: #dcfce7;
            --primary-text: #166534;

            --page-bg: #f4f7f6;
            --card-bg: #ffffff;
            --input-bg: #ffffff;
            --table-head: #f1f5f9;
            --table-hover: #f8fafc;

            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;

            --shadow: 0 5px 20px rgba(0,0,0,0.045);
        }

        body.theme-green {
            --primary: #16a34a;
            --primary-hover: #15803d;
            --primary-light: #dcfce7;
            --primary-text: #166534;
        }

        body.theme-red {
            --primary: #dc2626;
            --primary-hover: #b91c1c;
            --primary-light: #fee2e2;
            --primary-text: #991b1b;
        }

        body.theme-orange {
            --primary: #ea580c;
            --primary-hover: #c2410c;
            --primary-light: #ffedd5;
            --primary-text: #9a3412;
        }

        body.theme-dark {
            --primary: #22c55e;
            --primary-hover: #16a34a;
            --primary-light: #14532d;
            --primary-text: #bbf7d0;

            --page-bg: #111827;
            --card-bg: #1f2937;
            --input-bg: #111827;
            --table-head: #374151;
            --table-hover: #374151;

            --text-main: #f9fafb;
            --text-muted: #cbd5e1;
            --border: #374151;

            --shadow: 0 5px 20px rgba(0,0,0,0.18);
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: var(--page-bg);
            color: var(--text-main);
            transition: background .25s, color .25s;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .header h1 {
            margin: 0;
            color: var(--text-main);
            font-size: 29px;
            font-weight: 800;
        }

        .subtitle {
            color: var(--text-muted);
            margin-top: 8px;
            font-size: 14px;
        }

        .header-label {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary-text);
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        h2 {
            margin-top: 0;
            color: var(--text-main);
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 22px;
        }

        /* INVENTORY SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: var(--card-bg);
            padding: 23px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            border-left: 5px solid var(--primary);
        }

        .summary-card span {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: bold;
        }

        .summary-card h2 {
            color: var(--text-main);
            font-size: 31px;
            margin: 13px 0 0;
        }

        .good-card {
            border-left-color: #16a34a;
        }

        .warning-card {
            border-left-color: #d97706;
        }

        .danger-card {
            border-left-color: #dc2626;
        }

        /* FORMS */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: var(--text-main);
            font-weight: bold;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            background: var(--input-bg);
            color: var(--text-main);
            transition: border .2s, box-shadow .2s;
        }

        input::placeholder {
            color: var(--text-muted);
            opacity: .8;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-edit {
            background: var(--primary-light);
            color: var(--primary-text);
            padding: 9px 13px;
        }

        .btn-edit:hover {
            filter: brightness(.95);
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
            padding: 9px 13px;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        .form-button {
            margin-top: 22px;
        }

        .search-box {
            max-width: 350px;
            margin-bottom: 20px;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: var(--table-head);
            color: var(--text-muted);
            text-align: left;
            padding: 15px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            color: var(--text-main);
        }

        tr:hover td {
            background: var(--table-hover);
        }

        /* STOCK STATUS */

        .stock {
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }

        .stock-out {
            background: #fee2e2;
            color: #b91c1c;
        }

        .stock-low {
            background: #fef3c7;
            color: #92400e;
        }

        .stock-good {
            background: #dcfce7;
            color: #166534;
        }

        /* LOW STOCK ALERTS */

        .alert-card {
            border-top: 4px solid #d97706;
        }

        .alert-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .alert-header h2 {
            margin: 0;
        }

        .alert-count {
            background: #fef3c7;
            color: #92400e;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .alert-row-out td {
            background: rgba(220,38,38,.06);
        }

        .alert-row-low td {
            background: rgba(217,119,6,.06);
        }

        .alert-empty {
            text-align: center;
            padding: 28px;
            color: var(--primary-text);
            background: var(--primary-light);
            border-radius: 10px;
        }

        .alert-empty p {
            margin-bottom: 0;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        .empty-message {
            text-align: center;
            padding: 28px;
            color: var(--text-muted);
        }

        /* DARK THEME TABLE STATUS */

        body.theme-dark .stock-good {
            background: #14532d;
            color: #bbf7d0;
        }

        body.theme-dark .stock-low {
            background: #78350f;
            color: #fde68a;
        }

        body.theme-dark .stock-out {
            background: #7f1d1d;
            color: #fecaca;
        }

        body.theme-dark .btn-delete {
            background: #7f1d1d;
            color: #fecaca;
        }

        body.theme-dark .alert-count {
            background: #78350f;
            color: #fde68a;
        }

        body.theme-dark .alert-empty {
            background: #14532d;
            color: #bbf7d0;
        }

        @media (max-width: 900px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 750px) {
            body {
                padding: 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .header {
                display: block;
            }

            .header-label {
                margin-top: 15px;
            }

            .card {
                padding: 18px;
            }
        }

        @media (max-width: 400px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .summary-card h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body class="theme-{{ $currentTheme }}">
    @include('partials.home-button')

<div class="container">

    <!-- HEADER -->

    <div class="header">
        <div>
            <h1>B-REST POS</h1>
            <p class="subtitle">Product Management Dashboard</p>
        </div>

        <span class="header-label">PRODUCT MANAGEMENT</span>
    </div>

    <!-- ADD PRODUCT -->

    <div class="card">

        <h2>+ Add New Product</h2>

        <form method="POST" action="{{ url('/products') }}">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name"
                           placeholder="Enter product name" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category"
                           placeholder="Enter category" required>
                </div>

                <div class="form-group">
                    <label>Cost Price ({{ $currency }})</label>
                    <input type="number" name="cost_price"
                           placeholder="Enter cost price" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label>Selling Price ({{ $currency }})</label>
                    <input type="number" name="selling_price"
                           placeholder="Enter selling price" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" name="stock_quantity"
                           placeholder="Enter quantity" min="0" required>
                </div>

            </div>

            <div class="form-button">
                <button type="submit" class="btn btn-primary">
                    Save Product
                </button>
            </div>

        </form>

    </div>

    <!-- INVENTORY SUMMARY -->

    <div class="summary-grid">

        <div class="summary-card">
            <span>Total Products</span>
            <h2>{{ $totalProducts }}</h2>
        </div>

        <div class="summary-card good-card">
            <span>In Stock</span>
            <h2>{{ $inStock }}</h2>
        </div>

        <div class="summary-card warning-card">
            <span>Low Stock</span>
            <h2>{{ $lowStock }}</h2>
        </div>

        <div class="summary-card danger-card">
            <span>Out of Stock</span>
            <h2>{{ $outOfStock }}</h2>
        </div>

    </div>

    <!-- LOW STOCK ALERTS -->

    <div class="card alert-card">

        <div class="alert-header">
            <h2>⚠️ Stock Alerts</h2>

            <span class="alert-count">
                {{ $stockAlerts->count() }} Alerts
            </span>
        </div>

        @if($stockAlerts->count() > 0)

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Current Quantity</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($stockAlerts as $product)

                            <tr class="{{ $product->stock_quantity <= 0 ? 'alert-row-out' : 'alert-row-low' }}">

                                <td>
                                    <strong>{{ $product->name }}</strong>
                                </td>

                                <td>{{ $product->category }}</td>

                                <td>
                                    <strong>{{ $product->stock_quantity }}</strong>
                                </td>

                                <td>
                                    @if($product->stock_quantity <= 0)

                                        <span class="stock stock-out">
                                            OUT OF STOCK
                                        </span>

                                    @else

                                        <span class="stock stock-low">
                                            LOW STOCK
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    <a href="{{ url('/products/' . $product->id . '/edit') }}"
                                       class="btn btn-edit">
                                        Restock / Edit
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="alert-empty">
                <strong>All products are sufficiently stocked!</strong>
                <p>No low-stock or out-of-stock products at the moment.</p>
            </div>

        @endif

    </div>

    <!-- PRODUCT INVENTORY -->

    <div class="card">

        <h2>Product Inventory</h2>

        <input
            type="text"
            id="searchProduct"
            class="search-box"
            placeholder="Search products..."
            onkeyup="searchProducts()">

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Selling Price</th>
                        <th>Stock Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($products as $product)

                    <tr>
                        <td>
                            <strong>{{ $product->name }}</strong>
                        </td>

                        <td>{{ $product->category }}</td>

                        <td>
                            {{ $currencySymbol }}{{ number_format($product->selling_price, 2) }}
                        </td>

                        <td>

                            @if($product->stock_quantity <= 0)

                                <span class="stock stock-out">
                                    OUT OF STOCK
                                </span>

                            @elseif($product->stock_quantity <= $lowStockThreshold)

                                <span class="stock stock-low">
                                    LOW STOCK ({{ $product->stock_quantity }})
                                </span>

                            @else

                                <span class="stock stock-good">
                                    IN STOCK ({{ $product->stock_quantity }})
                                </span>

                            @endif

                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ url('/products/' . $product->id . '/edit') }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ url('/products/' . $product->id) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this product?');">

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
                        <td colspan="5" class="empty-message">
                            No products found. Add your first product above.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
function searchProducts() {

    let input = document.getElementById("searchProduct");
    let filter = input.value.toLowerCase();

    let table = document.querySelector(".card:last-child table");
    let rows = table.querySelectorAll("tbody tr");

    rows.forEach(function(row) {

        let text = row.textContent.toLowerCase();

        row.style.display = text.includes(filter) ? "" : "none";

    });
}
</script>

</body>
</html>

