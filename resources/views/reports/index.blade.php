
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports | B-REST POS</title>

    @php
        $setting = \App\Models\Setting::first();

        $theme = $setting->theme ?? 'green';

        $currencySymbol = match($setting->currency ?? 'NGN') {
            'USD' => '$',
            'GBP' => '£',
            'EUR' => '€',
            default => '₦',
        };

        $money = fn($amount) => $currencySymbol . number_format((float)($amount ?? 0), 2);
    @endphp

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --primary: #16a34a;
            --primary-dark: #15803d;
            --primary-light: #dcfce7;
            --page-bg: #f1f5f9;
            --surface: #ffffff;
            --text: #172033;
            --muted: #64748b;
            --border: #e2e8f0;
        }

        body.theme-red {
            --primary: #dc2626;
            --primary-dark: #b91c1c;
            --primary-light: #fee2e2;
        }

        body.theme-orange {
            --primary: #ea580c;
            --primary-dark: #c2410c;
            --primary-light: #ffedd5;
        }

        body.theme-dark {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #312e81;
            --page-bg: #111827;
            --surface: #1f2937;
            --text: #f8fafc;
            --muted: #cbd5e1;
            --border: #374151;
        }

        body {
            margin: 0;
            padding: 28px;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--page-bg);
            color: var(--text);
            transition: background .25s ease;
        }

        .container {
            max-width: 1450px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-icon {
            width: 58px;
            height: 58px;
            border-radius: 17px;
            display: grid;
            place-items: center;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 28px;
        }

        .header h1 {
            margin: 0 0 7px;
            font-size: 28px;
            letter-spacing: -.7px;
        }

        .header p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 17px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .primary-btn {
            background: var(--primary);
            color: white;
        }

        .primary-btn:hover {
            background: var(--primary-dark);
        }

        .secondary-btn {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .secondary-btn:hover {
            border-color: var(--primary);
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 30px 0 15px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 18px;
        }

        .section-heading p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .card {
            background: var(--surface);
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 4px 14px rgba(0,0,0,.035);
            min-width: 0;
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 19px;
        }

        .card-label {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .card-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            font-size: 19px;
            background: var(--primary-light);
            color: var(--primary);
        }

        .card h3 {
            margin: 0;
            font-size: 25px;
            line-height: 1.3;
            overflow-wrap: anywhere;
            color: var(--text);
        }

        .card-note {
            color: var(--muted);
            font-size: 11px;
            margin: 9px 0 0;
        }

        .green-text {
            color: #16a34a !important;
        }

        .blue-text {
            color: #3b82f6 !important;
        }

        .orange-text {
            color: #f97316 !important;
        }

        .purple-text {
            color: #a78bfa !important;
        }

        .section {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 23px;
            border-radius: 15px;
            margin-top: 25px;
            box-shadow: 0 4px 14px rgba(0,0,0,.035);
        }

        .section-title {
            margin: 0 0 7px;
            font-size: 18px;
        }

        .section-description {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 13px;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .payment-item {
            padding: 20px;
            border-radius: 12px;
            background: var(--page-bg);
            border: 1px solid var(--border);
        }

        .payment-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 14px;
        }

        .payment-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary);
        }

        .payment-item h3 {
            margin: 0;
            font-size: 22px;
            overflow-wrap: anywhere;
        }

        .filter {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin: 20px 0;
            padding: 15px;
            background: var(--page-bg);
            border-radius: 12px;
        }

        .filter label {
            font-size: 13px;
            font-weight: bold;
            color: var(--text);
        }

        input[type="date"] {
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            font-family: inherit;
        }

        button {
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .filter-btn {
            padding: 12px 19px;
            background: var(--primary);
            color: white;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
        }

        .reset-btn {
            padding: 12px 17px;
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            text-decoration: none;
            border: 1px solid var(--border);
            font-size: 13px;
            font-weight: bold;
        }

        .filter-result {
            color: var(--muted);
            font-size: 12px;
            margin-left: auto;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 13px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        th {
            color: var(--muted);
            background: var(--page-bg);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        td {
            color: var(--text);
        }

        tbody tr:hover {
            background: var(--page-bg);
        }

        .invoice {
            font-weight: bold;
            color: var(--primary);
        }

        .customer-name {
            font-weight: 600;
        }

        .date-text {
            color: var(--muted);
            white-space: nowrap;
        }

        .payment-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 11px;
            font-weight: bold;
        }

        .amount {
            font-weight: bold;
            white-space: nowrap;
        }

        .receipt-btn {
            display: inline-block;
            padding: 8px 12px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .receipt-btn:hover {
            background: var(--primary);
            color: white;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: var(--muted);
        }

        .empty-icon {
            display: block;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 25px 0 5px;
        }

        @media(max-width: 1050px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            body {
                padding: 15px;
            }

            .header h1 {
                font-size: 23px;
            }

            .header-icon {
                width: 48px;
                height: 48px;
                font-size: 23px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .payment-grid {
                grid-template-columns: 1fr;
            }

            .card h3 {
                font-size: 23px;
            }

            .section {
                padding: 17px;
            }

            .filter {
                align-items: stretch;
                flex-direction: column;
            }

            .filter input,
            .filter button,
            .filter a {
                width: 100%;
                text-align: center;
            }

            .filter-result {
                margin-left: 0;
            }
        }

        @media print {
            body {
                padding: 0;
                background: white;
                color: black;
            }

            .header-actions,
            .filter,
            .receipt-btn,
            .footer {
                display: none !important;
            }

            .card, .section {
                box-shadow: none;
                border: 1px solid #ddd;
                break-inside: avoid;
            }
        }
    </style>
</head>

<body class="theme-{{ $theme }}">
    @include('partials.home-button')

<div class="container">

    <!-- Page Header -->
    <div class="header">
        <div class="header-left">
            <div class="header-icon">📊</div>

            <div>
                <h1>Sales Reports</h1>
                <p>Monitor business performance and sales activities.</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="/dashboard" class="action-btn secondary-btn">
                ← Dashboard
            </a>

            <a href="/sales" class="action-btn primary-btn">
                + New Sale
            </a>
        </div>
    </div>

    <!-- Today's and Period Summary -->
    <div class="section-heading">
        <div>
            <h2>Performance Overview</h2>
            <p>Your sales performance across different periods.</p>
        </div>
    </div>

    <div class="cards">

        <div class="card">
            <div class="card-top">
                <p class="card-label">Today's Revenue</p>
                <div class="card-icon">💰</div>
            </div>

            <h3 class="green-text">{{ $money($todayRevenue) }}</h3>
            <p class="card-note">Revenue recorded today</p>
        </div>

        <div class="card">
            <div class="card-top">
                <p class="card-label">Today's Transactions</p>
                <div class="card-icon">🧾</div>
            </div>

            <h3 class="blue-text">{{ number_format($todayTransactions) }}</h3>
            <p class="card-note">Completed sales today</p>
        </div>

        <div class="card">
            <div class="card-top">
                <p class="card-label">This Week's Revenue</p>
                <div class="card-icon">📈</div>
            </div>

            <h3 class="orange-text">{{ $money($weekRevenue) }}</h3>
            <p class="card-note">Revenue since the start of this week</p>
        </div>

        <div class="card">
            <div class="card-top">
                <p class="card-label">This Month's Revenue</p>
                <div class="card-icon">📅</div>
            </div>

            <h3 class="purple-text">{{ $money($monthRevenue) }}</h3>
            <p class="card-note">Revenue since the start of this month</p>
        </div>

    </div>

    <!-- Overall Summary -->
    <div class="section-heading">
        <div>
            <h2>Business Summary</h2>
            <p>Overall recorded business figures.</p>
        </div>
    </div>

    <div class="cards">

        <div class="card">
            <div class="card-top">
                <p class="card-label">Total Revenue</p>
                <div class="card-icon">💵</div>
            </div>

            <h3>{{ $money($totalRevenue) }}</h3>
            <p class="card-note">Revenue from all recorded sales</p>
        </div>

        <div class="card">
            <div class="card-top">
                <p class="card-label">Total Transactions</p>
                <div class="card-icon">📋</div>
            </div>

            <h3>{{ number_format($totalTransactions) }}</h3>
            <p class="card-note">All recorded transactions</p>
        </div>

        <div class="card">
            <div class="card-top">
                <p class="card-label">Monthly Recorded Profit</p>
                <div class="card-icon">💹</div>
            </div>

            <h3 class="green-text">{{ $money($monthProfit) }}</h3>
            <p class="card-note">Based on recorded item cost prices</p>
        </div>

        <div class="card">
            <div class="card-top">
                <p class="card-label">Business</p>
                <div class="card-icon">🏪</div>
            </div>

            <h3 class="blue-text">B-REST POS</h3>
            <p class="card-note">Provision Center Management</p>
        </div>

    </div>

    <!-- Payment Breakdown -->
    <div class="section">

        <h2 class="section-title">Payment Method Breakdown</h2>

        <p class="section-description">
            Total recorded sales grouped by payment method.
        </p>

        <div class="payment-grid">

            <div class="payment-item">
                <div class="payment-label">
                    <span class="payment-dot"></span>
                    Cash Payments
                </div>

                <h3>{{ $money($paymentBreakdown['cash'] ?? 0) }}</h3>
            </div>

            <div class="payment-item">
                <div class="payment-label">
                    <span class="payment-dot"></span>
                    Bank Transfers
                </div>

                <h3>{{ $money($paymentBreakdown['transfer'] ?? 0) }}</h3>
            </div>

            <div class="payment-item">
                <div class="payment-label">
                    <span class="payment-dot"></span>
                    POS Payments
                </div>

                <h3>{{ $money($paymentBreakdown['pos'] ?? 0) }}</h3>
            </div>

        </div>

    </div>

    <!-- Sales Transactions -->
    <div class="section">

        <h2 class="section-title">Sales Transactions</h2>

        <p class="section-description">
            Review recorded sales, search by date and open individual receipts.
        </p>

        <form method="GET" action="{{ route('reports.index') }}" class="filter">

            <label for="reportDate">Select sales date:</label>

            <input
                type="date"
                id="reportDate"
                name="date"
                value="{{ request('date') }}"
            >

            <button type="submit" class="filter-btn">
                Filter Records
            </button>

            <a href="{{ route('reports.index') }}" class="reset-btn">
                Reset Filter
            </a>

            @if(request('date'))
                <span class="filter-result">
                    Showing sales for {{ request('date') }}
                </span>
            @else
                <span class="filter-result">
                    Showing all recorded sales
                </span>
            @endif

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Customer</th>
                        <th>Date & Time</th>
                        <th>Payment Method</th>
                        <th>Total Amount</th>
                        <th>Receipt</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($sales as $sale)

                        <tr>
                            <td class="invoice">
                                {{ $sale->invoice_number }}
                            </td>

                            <td class="customer-name">
                                {{ $sale->customer->name ?? 'Walk-in Customer' }}
                            </td>

                            <td class="date-text">
                                {{ $sale->created_at->timezone('Africa/Lagos')->format('d/m/Y h:i A') }}
                            </td>

                            <td>
                                <span class="payment-badge">
                                    {{ ucfirst($sale->payment_method) }}
                                </span>
                            </td>

                            <td class="amount">
                                {{ $money($sale->total_amount) }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('sales.receipt', $sale->id) }}"
                                    class="receipt-btn"
                                    target="_blank"
                                >
                                    View Receipt ↗
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                <span class="empty-icon">📭</span>
                                No sales transactions found for this date.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="footer">
        B-REST POS · Sales and Business Reports
    </div>

</div>

</body>
</html>

