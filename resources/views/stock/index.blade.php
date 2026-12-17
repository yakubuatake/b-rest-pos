
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory & Stock | B-REST POS</title>

    @php
        $setting = \App\Models\Setting::first();

        $theme = $setting->theme ?? 'green';

        $currency = match($setting->currency ?? 'NGN') {
            'USD' => '$',
            'GBP' => '£',
            'EUR' => '€',
            default => '₦',
        };
    @endphp

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --soft: #ecfdf5;
            --background: #f4f7f6;
            --card: #ffffff;
            --text: #172033;
            --muted: #718096;
            --border: #e5eaf0;
            --shadow: 0 8px 28px rgba(15,23,42,.05);
        }

        body.theme-red {
            --primary: #dc2626;
            --primary-dark: #b91c1c;
            --soft: #fef2f2;
            --background: #fff7f7;
        }

        body.theme-orange {
            --primary: #ea580c;
            --primary-dark: #c2410c;
            --soft: #fff7ed;
            --background: #fffaf5;
        }

        body.theme-dark {
            --primary: #10b981;
            --primary-dark: #059669;
            --soft: #1e293b;
            --background: #0f172a;
            --card: #1e293b;
            --text: #f1f5f9;
            --muted: #a0aec0;
            --border: #334155;
            --shadow: 0 8px 28px rgba(0,0,0,.15);
        }

        body {
            margin: 0;
            padding: 28px;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: .2s;
        }

        .container {
            max-width: 1350px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 7px;
            font-size: 27px;
            font-weight: 800;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 17px;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: var(--card);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--soft);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 23px;
        }

        .stat-card {
            background: var(--card);
            padding: 21px;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 75px;
            height: 75px;
            right: -20px;
            top: -22px;
            border-radius: 50%;
            background: var(--soft);
        }

        .stat-icon {
            font-size: 23px;
            margin-bottom: 13px;
            position: relative;
            z-index: 1;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            position: relative;
            z-index: 1;
        }

        .stat-value {
            font-size: 27px;
            font-weight: 800;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .stat-card.warning .stat-value {
            color: #d97706;
        }

        .stat-card.danger .stat-value {
            color: #dc2626;
        }

        .stat-card.purple .stat-value {
            color: #8b5cf6;
        }

        .card {
            background: var(--card);
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 15px;
            margin-bottom: 22px;
            box-shadow: var(--shadow);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 18px;
            margin: 0 0 6px;
        }

        .section-header p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .section-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--soft);
            font-size: 21px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group label,
        .filter-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        input, select {
            width: 100%;
            min-height: 45px;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--card);
            color: var(--text);
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--soft);
        }

        .form-help {
            font-size: 11px;
            color: var(--muted);
            margin-top: 6px;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .form-footer .btn {
            min-width: 190px;
        }

        .alert {
            padding: 15px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .errors ul {
            margin-bottom: 0;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 17px;
        }

        .filter-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
        }

        th {
            padding: 15px 13px;
            background: var(--soft);
            color: var(--muted);
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        tbody tr:hover {
            background: var(--soft);
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .badge-in {
            background: #dcfce7;
            color: #166534;
        }

        .badge-out {
            background: #fee2e2;
            color: #b91c1c;
        }

        .quantity-in {
            color: #059669;
            font-weight: 800;
        }

        .quantity-out {
            color: #dc2626;
            font-weight: 800;
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: var(--muted);
        }

        .empty-icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: var(--text);
            margin: 0 0 8px;
        }

        .empty p {
            font-size: 13px;
        }

        .table-note {
            font-size: 12px;
            color: var(--muted);
            margin-top: 15px;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            color: var(--muted);
            margin-top: 25px;
        }

        @media(max-width: 1050px) {
            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media(max-width: 750px) {
            body {
                padding: 16px;
            }

            .form-grid,
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .card {
                padding: 18px;
            }
        }

        @media(max-width: 450px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                flex: 1;
            }

            .form-footer .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body class="theme-{{ $theme }}">
    @include('partials.home-button')

<div class="container">

    <!-- PAGE HEADER -->
    <div class="header">

        <div>
            <h1>Inventory & Stock</h1>
            <p class="subtitle">
                Monitor stock levels and manage product movements.
            </p>
        </div>

        <div class="header-actions">
            <a href="/dashboard" class="btn btn-secondary">
                ← Dashboard
            </a>

            <a href="/products" class="btn btn-primary">
                + Manage Products
            </a>
        </div>

    </div>


    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert errors">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- INVENTORY STATISTICS -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-label">Total Products</div>
            <p class="stat-value">{{ number_format($totalProducts) }}</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🏬</div>
            <div class="stat-label">Total Stock Units</div>
            <p class="stat-value">{{ number_format($totalStock) }}</p>
        </div>

        <div class="stat-card warning">
            <div class="stat-icon">⚠️</div>
            <div class="stat-label">Low Stock Products</div>
            <p class="stat-value">{{ number_format($lowStockProducts) }}</p>
        </div>

        <div class="stat-card danger">
            <div class="stat-icon">🚫</div>
            <div class="stat-label">Out of Stock</div>
            <p class="stat-value">{{ number_format($outOfStockProducts) }}</p>
        </div>

        <div class="stat-card purple">
            <div class="stat-icon">🔄</div>
            <div class="stat-label">Stock Movements</div>
            <p class="stat-value">{{ number_format($totalMovements) }}</p>
        </div>

    </div>


    <!-- RECORD STOCK MOVEMENT -->
    <div class="card">

        <div class="section-header">

            <div>
                <h2>Record Stock Movement</h2>
                <p>Add newly purchased goods or record stock reductions.</p>
            </div>

            <div class="section-icon">📋</div>

        </div>

        <form method="POST" action="{{ route('stock.store') }}">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Select Product</label>

                    <select name="product_id" required>
                        <option value="">Choose a product</option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} — Stock: {{ $product->stock_quantity }}
                            </option>
                        @endforeach

                    </select>
                </div>


                <div class="form-group">
                    <label>Movement Type</label>

                    <select name="type" id="movementType" required>

                        <option value="in"
                            {{ old('type', 'in') == 'in' ? 'selected' : '' }}>
                            Stock In — New Supply
                        </option>

                        <option value="out"
                            {{ old('type') == 'out' ? 'selected' : '' }}>
                            Stock Out — Reduction
                        </option>

                    </select>
                </div>


                <div class="form-group">
                    <label>Quantity</label>

                    <input
                        type="number"
                        name="quantity"
                        min="1"
                        step="1"
                        value="{{ old('quantity') }}"
                        placeholder="Enter quantity"
                        required
                    >
                </div>


                <div class="form-group">
                    <label>Reason</label>

                    <input
                        type="text"
                        name="reason"
                        value="{{ old('reason') }}"
                        placeholder="e.g. New purchase, damage, expiry"
                    >

                    <div class="form-help">
                        Explain why the stock is changing.
                    </div>
                </div>


                <div class="form-group" id="unitCostGroup">
                    <label>
                        Purchase Cost Per Item ({{ $currency }})
                    </label>

                    <input
                        type="number"
                        name="unit_cost"
                        id="unitCost"
                        min="0"
                        step="0.01"
                        value="{{ old('unit_cost') }}"
                        placeholder="Enter purchase cost"
                    >

                    <div class="form-help">
                        Enter the buying price of one item for stock-in records.
                    </div>
                </div>

            </div>


            <div class="form-footer">
                <button type="submit" class="btn btn-primary">
                    ✓ Save Stock Movement
                </button>
            </div>

        </form>

    </div>


    <!-- STOCK MOVEMENT HISTORY -->
    <div class="card">

        <div class="section-header">

            <div>
                <h2>Stock Movement History</h2>
                <p>Review previous stock additions and reductions.</p>
            </div>

            <div class="section-icon">📚</div>

        </div>


        <!-- FILTERS -->
        <div class="filter-grid">

            <div class="filter-group">
                <label>Search Product</label>

                <input
                    type="text"
                    id="historySearch"
                    placeholder="Type product name..."
                >
            </div>


            <div class="filter-group">
                <label>Movement Type</label>

                <select id="historyType">
                    <option value="">All Movements</option>
                    <option value="in">Stock In</option>
                    <option value="out">Stock Out</option>
                </select>
            </div>


            <div class="filter-group">
                <label>Transaction Date</label>

                <input
                    type="date"
                    id="historyDate"
                >
            </div>

        </div>


        <div class="filter-actions">

            <button
                type="button"
                class="btn btn-secondary"
                onclick="clearHistoryFilters()"
            >
                Clear Filters
            </button>

        </div>


        <!-- HISTORY TABLE -->
        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Product</th>
                        <th>Movement</th>
                        <th>Quantity</th>
                        <th>Reason</th>
                        <th>Unit Cost</th>
                    </tr>
                </thead>


                <tbody id="historyTableBody">

                    @forelse($movements as $movement)

                        <tr
                            data-product="{{ strtolower($movement->product->name ?? 'deleted product') }}"
                            data-type="{{ $movement->type }}"
                            data-date="{{ $movement->created_at->timezone('Africa/Lagos')->format('Y-m-d') }}"
                        >

                            <td>
                                {{ $movement->created_at->timezone('Africa/Lagos')->format('d M Y, h:i A') }}
                            </td>


                            <td>
                                <strong>
                                    {{ $movement->product->name ?? 'Deleted Product' }}
                                </strong>
                            </td>


                            <td>

                                @if($movement->type == 'in')

                                    <span class="badge badge-in">
                                        STOCK IN
                                    </span>

                                @else

                                    <span class="badge badge-out">
                                        STOCK OUT
                                    </span>

                                @endif

                            </td>


                            <td>

                                @if($movement->type == 'in')

                                    <span class="quantity-in">
                                        +{{ number_format($movement->quantity) }}
                                    </span>

                                @else

                                    <span class="quantity-out">
                                        -{{ number_format($movement->quantity) }}
                                    </span>

                                @endif

                            </td>


                            <td>
                                {{ $movement->reason ?? '-' }}
                            </td>


                            <td>
                                @if($movement->unit_cost !== null)
                                    {{ $currency }}{{ number_format($movement->unit_cost, 2) }}
                                @else
                                    -
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                <div class="empty-icon">📦</div>
                                <strong>No Stock Movements Yet</strong>
                                <p>Your stock activity will appear here.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>


            <div
                id="noFilterResults"
                class="empty"
                style="display:none;"
            >
                <div class="empty-icon">🔎</div>
                <h3>No Matching Records</h3>
                <p>Try changing your search or clearing the filters.</p>
            </div>

        </div>


        <p class="table-note">
            Stock movement history is displayed using your existing recorded transactions.
        </p>

    </div>


    <div class="footer">
        B-REST PROVISION CENTER · Inventory Management
    </div>

</div>


<script>

    // Hide purchase cost when recording stock out.
    function updateMovementForm() {

        const movementType = document.getElementById('movementType').value;
        const costGroup = document.getElementById('unitCostGroup');

        if (movementType === 'out') {
            costGroup.style.display = 'none';
        } else {
            costGroup.style.display = 'block';
        }
    }


    // Filter stock movement history.
    function filterStockHistory() {

        const search = document.getElementById('historySearch')
            .value.toLowerCase().trim();

        const type = document.getElementById('historyType').value;

        const date = document.getElementById('historyDate').value;

        const rows = document.querySelectorAll(
            '#historyTableBody tr[data-product]'
        );

        let visibleCount = 0;

        rows.forEach(row => {

            const product = row.dataset.product;
            const movementType = row.dataset.type;
            const movementDate = row.dataset.date;

            const matchesProduct = product.includes(search);

            const matchesType =
                type === '' || movementType === type;

            const matchesDate =
                date === '' || movementDate === date;

            const visible =
                matchesProduct && matchesType && matchesDate;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }

        });

        const noResults = document.getElementById('noFilterResults');

        noResults.style.display =
            visibleCount === 0 && rows.length > 0 ? 'block' : 'none';

    }


    // Clear all history filters.
    function clearHistoryFilters() {

        document.getElementById('historySearch').value = '';
        document.getElementById('historyType').value = '';
        document.getElementById('historyDate').value = '';

        filterStockHistory();

    }


    document.getElementById('movementType')
        .addEventListener('change', updateMovementForm);

    document.getElementById('historySearch')
        .addEventListener('input', filterStockHistory);

    document.getElementById('historyType')
        .addEventListener('change', filterStockHistory);

    document.getElementById('historyDate')
        .addEventListener('change', filterStockHistory);


    updateMovementForm();

</script>

</body>
</html>

