
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>B-REST POS | Dashboard</title>

    @php
        $theme = $setting?->theme ?? 'green';

        $currencySymbols = [
            'NGN' => '₦',
            'USD' => '$',
            'GBP' => '£',
            'EUR' => '€',
        ];

        $currencySymbol = $currencySymbols[$setting?->currency ?? 'NGN'] ?? '₦';

        $user = auth()->user();
        $isAdmin = $user && $user->role === 'admin';
    @endphp

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #16a34a;
            --primary-dark: #15803d;
            --primary-light: #dcfce7;
            --sidebar: #102b20;
            --sidebar-hover: #1d4935;
            --background: #f3f7f4;
            --card: #ffffff;
            --text: #172b21;
            --muted: #718078;
            --border: #e5ede7;
            --banner-one: #15803d;
            --banner-two: #22a65b;
            --shadow: 0 8px 30px rgba(20, 50, 32, .06);
        }

        body.theme-green {
            --primary: #16a34a;
            --primary-dark: #15803d;
            --primary-light: #dcfce7;
            --sidebar: #102b20;
            --sidebar-hover: #1d4935;
            --background: #f3f7f4;
            --card: #ffffff;
            --text: #172b21;
            --muted: #718078;
            --border: #e5ede7;
            --banner-one: #15803d;
            --banner-two: #22a65b;
        }

        body.theme-red {
            --primary: #dc2626;
            --primary-dark: #b91c1c;
            --primary-light: #fee2e2;
            --sidebar: #351515;
            --sidebar-hover: #652020;
            --background: #fff5f5;
            --card: #ffffff;
            --text: #351919;
            --muted: #806c6c;
            --border: #f1dddd;
            --banner-one: #b91c1c;
            --banner-two: #ef4444;
        }

        body.theme-orange {
            --primary: #ea580c;
            --primary-dark: #c2410c;
            --primary-light: #ffedd5;
            --sidebar: #382010;
            --sidebar-hover: #633719;
            --background: #fff8f1;
            --card: #ffffff;
            --text: #382416;
            --muted: #837264;
            --border: #f2e5d8;
            --banner-one: #c2410c;
            --banner-two: #f97316;
        }

        body.theme-dark {
            --primary: #60a5fa;
            --primary-dark: #3b82f6;
            --primary-light: #1e3a5f;
            --sidebar: #090f1b;
            --sidebar-hover: #1e293b;
            --background: #111827;
            --card: #1f2937;
            --text: #f1f5f9;
            --muted: #a0aec0;
            --border: #374151;
            --banner-one: #172554;
            --banner-two: #1d4ed8;
            --shadow: 0 8px 30px rgba(0, 0, 0, .15);
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            transition: background .25s, color .25s;
        }

        a {
            text-decoration: none;
        }

        .app {
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            background: var(--sidebar);
            color: white;
            padding: 25px 17px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand-area {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 30px;
            border-bottom: 1px solid rgba(255,255,255,.1);
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: white;
            font-size: 22px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-description {
            font-size: 10px;
            color: #a7b9ae;
            margin-top: 4px;
        }

        .nav-heading {
            font-size: 10px;
            color: #91a69a;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0 12px;
            margin: 23px 0 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            margin-bottom: 5px;
            color: #d6e3da;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--primary);
            color: white;
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: 35px;
            padding: 15px 12px;
            border-radius: 10px;
            background: rgba(255,255,255,.07);
            color: #d6e3da;
            font-size: 11px;
            line-height: 1.7;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 255px;
            padding: 30px 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-size: 27px;
            font-weight: 750;
            letter-spacing: -.7px;
        }

        .page-heading p {
            color: var(--muted);
            margin-top: 6px;
            font-size: 13px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .date-display {
            background: var(--card);
            border: 1px solid var(--border);
            padding: 11px 15px;
            border-radius: 10px;
            color: var(--muted);
            font-size: 12px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--card);
            padding: 9px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 800;
            font-size: 14px;
        }

        .user-name {
            font-size: 12px;
            font-weight: 700;
        }

        .user-role {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
            text-transform: capitalize;
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 17px;
            border: none;
            border-radius: 10px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #b91c1c;
            color: white;
        }
        /* WELCOME BANNER */

        .welcome-banner {
            position: relative;
            overflow: hidden;
            padding: 32px;
            border-radius: 17px;
            background: linear-gradient(
                120deg,
                var(--banner-one),
                var(--banner-two)
            );
            color: white;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
        }

        .welcome-banner::after {
            content: '';
            position: absolute;
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            right: 40px;
            top: -100px;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
            right: 180px;
            bottom: -115px;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-label {
            display: inline-block;
            padding: 6px 11px;
            background: rgba(255,255,255,.16);
            border-radius: 20px;
            font-size: 10px;
            margin-bottom: 13px;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .welcome-banner h2 {
            font-size: 25px;
            margin-bottom: 9px;
        }

        .welcome-banner p {
            font-size: 13px;
            color: rgba(255,255,255,.85);
            line-height: 1.6;
            max-width: 600px;
        }

        /* SECTION TITLES */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 32px 0 17px;
            gap: 10px;
        }

        .section-heading h2 {
            font-size: 17px;
            font-weight: 750;
        }

        .section-heading span {
            font-size: 11px;
            color: var(--muted);
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 21px;
            box-shadow: var(--shadow);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0,0,0,.08);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 20px;
        }

        .icon-blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .icon-green {
            background: #dcfce7;
            color: #16a34a;
        }

        .icon-orange {
            background: #ffedd5;
            color: #ea580c;
        }

        .icon-red {
            background: #fee2e2;
            color: #dc2626;
        }

        body.theme-dark .icon-blue {
            background: #1e3a5f;
            color: #93c5fd;
        }

        body.theme-dark .icon-green {
            background: #14532d;
            color: #86efac;
        }

        body.theme-dark .icon-orange {
            background: #7c2d12;
            color: #fdba74;
        }

        body.theme-dark .icon-red {
            background: #7f1d1d;
            color: #fca5a5;
        }

        .stat-label {
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
        }

        .stat-value {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .stat-description {
            font-size: 11px;
            color: var(--muted);
            margin-top: 8px;
        }

        /* QUICK ACTIONS */

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .action-card {
            display: block;
            background: var(--card);
            padding: 22px;
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            color: var(--text);
            transition: .2s;
        }

        .action-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: 0 12px 25px rgba(0,0,0,.08);
        }

        .action-icon {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 13px;
            font-size: 21px;
            margin-bottom: 16px;
        }

        .action-card h3 {
            font-size: 14px;
            margin-bottom: 8px;
        }

        .action-card p {
            font-size: 11px;
            line-height: 1.6;
            color: var(--muted);
        }

        .action-arrow {
            display: block;
            text-align: right;
            color: var(--primary);
            font-size: 19px;
            margin-top: 10px;
        }

        /* FOOTER */

        .footer {
            margin-top: 45px;
            padding: 20px 0;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 11px;
            color: var(--muted);
        }

        /* MOBILE */

        @media(max-width: 1150px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 25px;
            }
        }

        @media(max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                bottom: auto;
                padding: 15px;
            }

            .brand-area {
                padding-bottom: 15px;
                margin-bottom: 12px;
            }

            .nav-heading {
                margin-top: 14px;
            }

            .nav-link {
                display: inline-flex;
                padding: 10px 11px;
                margin: 3px 2px;
                font-size: 11px;
            }

            .sidebar-bottom {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar-right {
                width: 100%;
                justify-content: space-between;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .welcome-banner {
                padding: 24px 20px;
            }

            .welcome-banner h2 {
                font-size: 21px;
            }
        }

        @media(max-width: 480px) {
            .stats-grid,
            .actions-grid {
                grid-template-columns: 1fr;
            }

            .date-display {
                font-size: 10px;
                padding: 10px;
            }

            .user-profile {
                padding: 7px 9px;
            }

            .stat-value {
                font-size: 25px;
            }
        }
    </style>
</head>

<body class="theme-{{ $theme }}">
    @include('partials.home-button')

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand-area">
            <div class="brand-icon">B</div>

            <div>
                <div class="brand-name">B-REST POS</div>
                <div class="brand-description">
                    Provision Center Management
                </div>
            </div>
        </div>

        <div class="nav-heading">Main Menu</div>

        <a href="{{ route('dashboard') }}" class="nav-link active">
            <span class="nav-icon">&#8962;</span>
            Dashboard
        </a>

        <a href="{{ route('sales.index') }}" class="nav-link">
            <span class="nav-icon">&#10133;</span>
            New Sale
        </a>

        <a href="{{ route('sales.history') }}" class="nav-link">
            <span class="nav-icon">&#128203;</span>
            Sales History
        </a>

        @if($isAdmin)

            <a href="/products" class="nav-link">
                <span class="nav-icon">&#128230;</span>
                Products
            </a>

            <a href="{{ route('stock.index') }}" class="nav-link">
                <span class="nav-icon">&#128717;</span>
                Inventory & Stock
            </a>

            <div class="nav-heading">Management</div>

            <a href="{{ route('reports.index') }}" class="nav-link">
                <span class="nav-icon">&#128202;</span>
                Sales Reports
            </a>

            <a href="{{ route('settings.index') }}" class="nav-link">
                <span class="nav-icon">&#9881;</span>
                Settings
            </a>

            <div class="nav-heading">Administration</div>

            <a href="{{ route('users.index') }}" class="nav-link">
                <span class="nav-icon">&#128100;</span>
                User Management
            </a>

        @endif

        <div class="nav-heading">Account</div>

        <a href="{{ route('profile.edit') }}" class="nav-link">
            <span class="nav-icon">&#128101;</span>
            My Profile
        </a>

        <div class="sidebar-bottom">
            <strong>B-REST POS</strong><br>
            Local Business Management System<br>
            Version 1.0
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOP BAR -->
        <header class="topbar">

            <div class="page-heading">
                <h1>Dashboard</h1>
                <p>
                    Welcome back! Here's what's happening in your business.
                </p>
            </div>

            <div class="topbar-right">

                <div class="date-display">
                    ◷ {{ now()->timezone('Africa/Lagos')->format('D, d M Y') }}
                </div>

                <div class="user-profile">

                    <div class="avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div>
                        <div class="user-name">{{ $user->name }}</div>

                        <div class="user-role">
                            {{ str_replace('_', ' ', $user->role ?? 'staff') }}
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-button">
                            <span aria-hidden="true">&#10162;</span>
                            <span>Log Out</span>
                        </button>
                    </form>

                </div>

            </div>

        </header>

        <!-- WELCOME BANNER -->
        <section class="welcome-banner">

            <div class="welcome-content">

                <span class="welcome-label">
                    {{ $isAdmin ? 'Business Overview' : 'Cashier Workspace' }}
                </span>

                <h2>Welcome to B-REST POS, {{ $user->name }}!</h2>

                <p>
                    @if($isAdmin)
                        Manage your products, inventory, sales and business
                        performance from one convenient place.
                        Your business operations, made simpler.
                    @else
                        Welcome to your sales workspace. You can process
                        customer transactions, check previous sales and
                        manage your personal profile from here.
                    @endif
                </p>

            </div>

        </section>

        <!-- BUSINESS STATISTICS -->
        <div class="section-heading">
            <h2>{{ $isAdmin ? 'Business Overview' : 'Sales Overview' }}</h2>
            <span>
                {{ $isAdmin ? "Today's business summary" : "Your sales summary today" }}
            </span>
        </div>

        <section class="stats-grid">

            @if($isAdmin)

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Total Products</div>
                        <div class="stat-icon icon-blue">&#128230;</div>
                    </div>

                    <div class="stat-value">
                        {{ number_format($totalProducts) }}
                    </div>

                    <div class="stat-description">
                        Registered products in your shop
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Inventory Quantity</div>
                        <div class="stat-icon icon-green">&#128717;</div>
                    </div>

                    <div class="stat-value">
                        {{ number_format($totalStock) }}
                    </div>

                    <div class="stat-description">
                        Total units currently in stock
                    </div>
                </div>

            @endif

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Today's Sales</div>
                    <div class="stat-icon icon-orange">&#128717;</div>
                </div>

                <div class="stat-value">
                    {{ $currencySymbol }}{{ number_format($todaySales, 2) }}
                </div>

                <div class="stat-description">
                    {{ number_format($todayTransactions) }}
                    transactions today
                </div>
            </div>

            @if($isAdmin)

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Low Stock Products</div>
                        <div class="stat-icon icon-red">&#128717;</div>
                    </div>

                    <div class="stat-value">
                        {{ number_format($lowStock) }}
                    </div>

                    <div class="stat-description">
                        {{ number_format($outOfStock) }}
                        products out of stock
                    </div>
                </div>

            @endif

        </section>

        <!-- QUICK ACTIONS -->
        <div class="section-heading">
            <h2>Quick Actions</h2>
            <span>Access your frequently used tools</span>
        </div>

        <section class="actions-grid">

            <!-- Available to Admin and Cashier -->
            <a href="{{ route('sales.index') }}" class="action-card">
                <div class="action-icon">&#10133;</div>

                <h3>New Sale</h3>

                <p>
                    Start a customer transaction, add products
                    and print receipts.
                </p>

                <span class="action-arrow">&#8594;</span>
            </a>

            <a href="{{ route('sales.history') }}" class="action-card">
                <div class="action-icon">&#128203;</div>

                <h3>Sales History</h3>

                <p>
                    Review previous transactions and
                    access customer receipts.
                </p>

                <span class="action-arrow">&#8594;</span>
            </a>

            <!-- Admin-only Actions -->
            @if($isAdmin)

                <a href="/products" class="action-card">
                    <div class="action-icon">&#128230;</div>

                    <h3>Manage Products</h3>

                    <p>
                        Add new products, update prices and
                        manage your product catalogue.
                    </p>

                    <span class="action-arrow">&#8594;</span>
                </a>

                <a href="{{ route('stock.index') }}" class="action-card">
                    <div class="action-icon">&#128717;</div>

                    <h3>Inventory Management</h3>

                    <p>
                        Monitor available stock and record
                        new stock movements.
                    </p>

                    <span class="action-arrow">&#8594;</span>
                </a>

                <a href="{{ route('reports.index') }}" class="action-card">
                    <div class="action-icon">&#128202;</div>

                    <h3>Business Reports</h3>

                    <p>
                        Monitor revenue, transactions and
                        recorded business profit.
                    </p>

                    <span class="action-arrow">&#8594;</span>
                </a>

                <a href="{{ route('settings.index') }}" class="action-card">
                    <div class="action-icon">&#9881;</div>

                    <h3>System Settings</h3>

                    <p>
                        Customize your shop information,
                        themes and receipt preferences.
                    </p>

                    <span class="action-arrow">&#8594;</span>
                </a>

                <a href="{{ route('users.index') }}" class="action-card">
                    <div class="action-icon">&#128100;</div>

                    <h3>User Management</h3>

                    <p>
                        Create staff accounts, assign roles
                        and manage account permissions.
                    </p>

                    <span class="action-arrow">&#8594;</span>
                </a>

            @endif

        </section>

        
<!-- FOOTER -->
<footer class="footer" style="
    margin-top: 35px;
    padding: 22px 15px;
    text-align: center;
    background: rgba(255,255,255,0.75);
    border: 1px solid rgba(180,140,100,0.18);
    border-radius: 16px;
    line-height: 1.8;
">
    <div style="font-size: 15px; font-weight: 800; color: #b45309;">
        B-REST POS
    </div>

    <div style="font-size: 13px; color: #555; margin-top: 5px;">
        Designed and Developed with Pride by
        <strong style="color: #b45309;">King Geckos Atake</strong>
    </div>

    <div style="font-size: 12px; color: #666; margin-top: 7px;">
        <span>Phone: 08140027062</span>
        <span style="margin: 0 8px;">|</span>
        <span>Email: geckosyaks@gmail.com</span>
    </div>

    <div style="
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid #eee;
        font-size: 11px;
        color: #888;
    ">
        &#169; {{ date('Y') }} B-REST POS. All Rights Reserved.
    </div>
</footer>


    </main>

</div>

</body>
</html>

