
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales History | B-REST POS</title>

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
            --shadow: 0 8px 30px rgba(15, 23, 42, .05);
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
            --shadow: 0 8px 30px rgba(0, 0, 0, .15);
        }

        body {
            margin: 0;
            padding: 30px;
            background: var(--background);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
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
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 28px;
        }

        .header-left h1 {
            font-size: 29px;
            margin: 0 0 7px;
            font-weight: 800;
        }

        .header-left p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: .2s;
        }

        .button:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .button-secondary {
            background: var(--card);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .button-secondary:hover {
            background: var(--soft);
            color: var(--text);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: var(--card);
            padding: 23px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            right: -20px;
            top: -25px;
            width: 95px;
            height: 95px;
            background: var(--soft);
            border-radius: 50%;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 13px;
            position: relative;
            z-index: 1;
        }

        .stat-value {
            font-size: 27px;
            font-weight: 800;
            margin: 0 0 8px;
            position: relative;
            z-index: 1;
            overflow-wrap: anywhere;
        }

        .stat-note {
            font-size: 12px;
            color: var(--muted);
            position: relative;
            z-index: 1;
        }

        .stat-icon {
            position: absolute;
            right: 20px;
            top: 18px;
            font-size: 25px;
            z-index: 2;
        }

        .main-card {
            background: var(--card);
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            margin-bottom: 22px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            font-size: 19px;
            margin: 0;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 5px 0 0;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .payment-item {
            background: var(--soft);
            border-radius: 12px;
            padding: 18px;
        }

        .payment-item span {
            color: var(--muted);
            font-size: 13px;
            display: block;
            margin-bottom: 9px;
        }

        .payment-item strong {
            font-size: 20px;
            font-weight: 800;
        }

        .filter-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .filter-form input {
            padding: 13px 14px;
            border: 1px solid var(--border);
            background: var(--card);
            color: var(--text);
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            min-height: 44px;
        }

        .filter-form input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--soft);
        }

        .search-input {
            flex: 1;
            min-width: 220px;
        }

        .date-input {
            min-width: 160px;
        }

        .sales-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .sales-summary h3 {
            margin: 0;
            font-size: 17px;
        }

        .sales-count {
            background: var(--soft);
            color: var(--primary);
            border-radius: 30px;
            padding: 7px 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th {
            background: var(--soft);
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-weight: 700;
            padding: 15px 13px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
            white-space: nowrap;
            vertical-align: top;
        }

        tbody tr:hover {
            background: var(--soft);
        }

        .invoice {
            font-weight: 800;
            color: var(--primary);
        }

        .amount {
            font-weight: 700;
        }

        .payment-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: var(--soft);
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
        }

        .receipt-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 11px;
            border-radius: 8px;
            background: var(--soft);
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            font-size: 12px;
        }

        .receipt-link:hover {
            background: var(--primary);
            color: white;
        }

        .cancel-form {
            margin-top: 10px;
            min-width: 190px;
            white-space: normal;
        }

        .cancel-form textarea {
            width: 100%;
            min-height: 65px;
            resize: vertical;
            padding: 9px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--card);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        .cancel-form textarea:focus {
            outline: 2px solid var(--primary);
            border-color: var(--primary);
        }

        .cancel-button {
            margin-top: 7px;
            padding: 9px 13px;
            border: none;
            border-radius: 7px;
            background: #dc2626;
            color: white;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .cancel-button:hover {
            background: #b91c1c;
        }

        .cancelled-badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 7px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 11px;
            font-weight: 800;
        }

        .cancelled-details {
            margin-top: 8px;
            white-space: normal;
            min-width: 180px;
            max-width: 240px;
            font-size: 12px;
            line-height: 1.6;
            color: var(--muted);
        }

        .cancelled-row {
            opacity: .85;
        }

        .alert {
            padding: 15px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.6;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert ul {
            margin: 6px 0 0;
            padding-left: 20px;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty h3 {
            margin: 0 0 8px;
        }

        .empty p {
            color: var(--muted);
            font-size: 14px;
        }

        .footer-note {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            margin-top: 25px;
        }

        @media(max-width: 850px) {
            body {
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .payment-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 550px) {
            body {
                padding: 13px;
            }

            .header-left h1 {
                font-size: 23px;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .button {
                flex: 1;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                padding: 19px;
            }

            .stat-value {
                font-size: 24px;
            }

            .main-card {
                padding: 17px;
            }

            .filter-form {
                flex-direction: column;
            }

            .filter-form input,
            .filter-form button,
            .filter-form a {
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

            <div class="header-left">
                <h1>Sales History</h1>
                <p>Monitor transactions, revenue and payment records.</p>
            </div>

            <div class="header-actions">
                <a href="/dashboard" class="button button-secondary">
                    ← Dashboard
                </a>

                <a href="{{ route('sales.index') }}" class="button">
                    + New Sale
                </a>
            </div>

        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="alert alert-success">
                <strong>Success!</strong> {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGES -->
        @if($errors->any())
            <div class="alert alert-error">
                <strong>Unable to complete the requested action.</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- SALES STATISTICS -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-label">Total Revenue</div>

                <h2 class="stat-value">
                    {{ $currency }}{{ number_format($totalRevenue, 2) }}
                </h2>

                <div class="stat-note">Revenue from active sales</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🧾</div>
                <div class="stat-label">Today's Transactions</div>

                <h2 class="stat-value">
                    {{ number_format($todaySales) }}
                </h2>

                <div class="stat-note">Active sales recorded today</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📈</div>
                <div class="stat-label">Today's Revenue</div>

                <h2 class="stat-value">
                    {{ $currency }}{{ number_format($todayRevenue, 2) }}
                </h2>

                <div class="stat-note">Revenue from active sales today</div>
            </div>

        </div>

        <!-- PAYMENT BREAKDOWN -->
        <div class="main-card">

            <div class="section-heading">
                <div>
                    <h2>Payment Breakdown</h2>
                    <p>Revenue grouped by payment method.</p>
                </div>
            </div>

            <div class="payment-grid">

                <div class="payment-item">
                    <span>💵 Cash Payments</span>

                    <strong>
                        {{ $currency }}{{ number_format($paymentBreakdown['cash'] ?? 0, 2) }}
                    </strong>
                </div>

                <div class="payment-item">
                    <span>🏦 Bank Transfers</span>

                    <strong>
                        {{ $currency }}{{ number_format($paymentBreakdown['transfer'] ?? 0, 2) }}
                    </strong>
                </div>

                <div class="payment-item">
                    <span>💳 POS Payments</span>

                    <strong>
                        {{ $currency }}{{ number_format($paymentBreakdown['pos'] ?? 0, 2) }}
                    </strong>
                </div>

            </div>

        </div>

        <!-- SALES RECORDS -->
        <div class="main-card">

            <div class="section-heading">
                <div>
                    <h2>Transaction Records</h2>
                    <p>Search, review and manage previous sales.</p>
                </div>
            </div>

            <!-- SEARCH AND FILTER -->
            <form method="GET"
                  action="{{ route('sales.history') }}"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search invoice number..."
                    class="search-input"
                >

                <input
                    type="date"
                    name="date"
                    value="{{ $date ?? '' }}"
                    class="date-input"
                >

                <button type="submit" class="button">
                    🔍 Search
                </button>

                <a href="{{ route('sales.history') }}"
                   class="button button-secondary">
                    Clear Filters
                </a>

            </form>

            <!-- RECORD COUNT -->
            <div class="sales-summary">

                <h3>All Transactions</h3>

                <span class="sales-count">
                    {{ $sales->count() }} Records
                </span>

            </div>

            @if($sales->count() > 0)

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Invoice Number</th>
                                <th>Date & Time</th>
                                <th>Total Amount</th>
                                <th>Amount Paid</th>
                                <th>Change</th>
                                <th>Payment Method</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($sales as $sale)

                                <tr class="{{ $sale->cancelled_at ? 'cancelled-row' : '' }}">

                                    <td class="invoice">
                                        {{ $sale->invoice_number }}

                                        @if($sale->cancelled_at)
                                            <div style="margin-top: 7px;">
                                                <span class="cancelled-badge">
                                                    CANCELLED
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $sale->created_at->timezone('Africa/Lagos')->format('d M Y, h:i A') }}
                                    </td>

                                    <td class="amount">
                                        {{ $currency }}{{ number_format($sale->total_amount, 2) }}
                                    </td>

                                    <td>
                                        {{ $currency }}{{ number_format($sale->paid_amount, 2) }}
                                    </td>

                                    <td>
                                        {{ $currency }}{{ number_format($sale->change_amount, 2) }}
                                    </td>

                                    <td>
                                        <span class="payment-badge">
                                            {{ ucfirst($sale->payment_method) }}
                                        </span>
                                    </td>

                                    <td style="min-width: 220px;">

                                        <!-- RECEIPT LINK -->
                                        <a
                                            href="{{ route('sales.receipt', $sale->id) }}"
                                            class="receipt-link"
                                            target="_blank"
                                        >
                                            🧾 View Receipt
                                        </a>

                                        @if($sale->cancelled_at)

                                            <!-- CANCELLED SALE DETAILS -->
                                            <div class="cancelled-details">

                                                <strong>Cancellation details</strong><br>

                                                Date:
                                                {{ $sale->cancelled_at->timezone('Africa/Lagos')->format('d M Y, h:i A') }}
                                                <br>

                                                Reason:
                                                {{ $sale->cancellation_reason }}

                                                @if($sale->cancelledBy)
                                                    <br>
                                                    Cancelled by:
                                                    {{ $sale->cancelledBy->name }}
                                                @endif

                                            </div>

                                        @elseif(auth()->user()->role === 'admin')

                                            <!-- ADMIN CANCELLATION FORM -->
                                            <form
                                                action="{{ route('sales.cancel', $sale->id) }}"
                                                method="POST"
                                                class="cancel-form"
                                                onsubmit="return confirm('WARNING: Are you sure you want to cancel this sale? The stock will be restored. This action cannot be undone.');"
                                            >

                                                @csrf

                                                <textarea
                                                    name="cancellation_reason"
                                                    required
                                                    maxlength="1000"
                                                    placeholder="Enter reason for cancellation..."
                                                ></textarea>

                                                <button
                                                    type="submit"
                                                    class="cancel-button"
                                                >
                                                    Cancel Sale
                                                </button>

                                            </form>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty">

                    <div class="empty-icon">📭</div>

                    <h3>No Sales Found</h3>

                    <p>
                        No transactions match your search.
                        Try clearing your filters or record a new sale.
                    </p>

                    <a href="{{ route('sales.index') }}" class="button">
                        + Start New Sale
                    </a>

                </div>

            @endif

        </div>

        <div class="footer-note">
            B-REST PROVISION CENTER · Sales Management
        </div>

    </div>

</body>
</html>
