
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B-REST POS | Settings Centre</title>

    @php
        $theme = old('theme', $setting->theme ?? 'green');

        $themes = [
            'green' => ['name' => 'Green', 'color' => '#15803d'],
            'red' => ['name' => 'Red', 'color' => '#dc2626'],
            'orange' => ['name' => 'Orange', 'color' => '#ea580c'],
            'dark' => ['name' => 'Dark', 'color' => '#64748b'],
        ];

        $currency = old('currency', $setting->currency ?? 'NGN');
    @endphp

    <style>
        * { box-sizing: border-box; }

        body.theme-green {
            --accent: #15803d;
            --accent-hover: #166534;
            --page-bg: #f0fdf4;
            --card-bg: #ffffff;
            --text: #14532d;
            --muted: #64748b;
            --border: #bbf7d0;
            --input-bg: #ffffff;
        }

        body.theme-red {
            --accent: #dc2626;
            --accent-hover: #b91c1c;
            --page-bg: #fef2f2;
            --card-bg: #ffffff;
            --text: #7f1d1d;
            --muted: #78716c;
            --border: #fecaca;
            --input-bg: #ffffff;
        }

        body.theme-orange {
            --accent: #ea580c;
            --accent-hover: #c2410c;
            --page-bg: #fff7ed;
            --card-bg: #ffffff;
            --text: #7c2d12;
            --muted: #78716c;
            --border: #fed7aa;
            --input-bg: #ffffff;
        }

        body.theme-dark {
            --accent: #64748b;
            --accent-hover: #475569;
            --page-bg: #0f172a;
            --card-bg: #1e293b;
            --text: #f8fafc;
            --muted: #cbd5e1;
            --border: #334155;
            --input-bg: #0f172a;
        }

        body {
            margin: 0;
            padding: 28px 18px;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: var(--page-bg);
            color: var(--text);
            transition: background .25s, color .25s;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 29px;
            margin: 0;
        }

        .header p {
            color: var(--muted);
            margin: 8px 0 0;
            font-size: 14px;
        }

        .header-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-btn {
            text-decoration: none;
            padding: 12px 17px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
        }

        .nav-btn.primary {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        .intro {
            background: linear-gradient(120deg, var(--accent), var(--accent-hover));
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .intro h2 {
            margin: 0 0 8px;
            font-size: 21px;
        }

        .intro p {
            margin: 0;
            font-size: 13px;
            opacity: .9;
            line-height: 1.6;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            background: var(--page-bg);
            border-radius: 10px;
            font-size: 20px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 18px;
        }

        .description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 23px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            background: var(--input-bg);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(100,100,100,.10);
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .theme-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 13px;
        }

        .theme-option input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }

        .theme-label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px 12px;
            border: 2px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            background: var(--card-bg);
            transition: .2s;
        }

        .theme-option input:checked + .theme-label {
            border-color: var(--accent);
            background: var(--page-bg);
        }

        .theme-option input:focus-visible + .theme-label {
            outline: 3px solid var(--accent);
        }

        .theme-dot {
            width: 21px;
            height: 21px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .note {
            background: var(--page-bg);
            border: 1px solid var(--border);
            color: var(--muted);
            padding: 14px;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 12px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .error-summary {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .save-area {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            margin: 25px 0 10px;
            flex-wrap: wrap;
        }

        .save-btn {
            border: none;
            background: var(--accent);
            color: white;
            padding: 16px 30px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .save-btn:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            margin-top: 28px;
        }

        @media(max-width: 700px) {
            body { padding: 18px 12px; }
            .form-grid { grid-template-columns: 1fr; gap: 0; }
            .theme-grid { grid-template-columns: repeat(2, 1fr); }
            .card { padding: 19px; }
            .header h1 { font-size: 23px; }
        }

        @media(max-width: 380px) {
            .theme-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body class="theme-{{ $theme }}">
    @include('partials.home-button')

<div class="container">

    <div class="header">
        <div>
            <h1>Settings Centre</h1>
            <p>Manage your B-REST Provision Center system preferences.</p>
        </div>

        <div class="header-links">
            <a href="{{ route('dashboard') }}" class="nav-btn">Dashboard</a>
            <a href="{{ route('sales.index') }}" class="nav-btn primary">New Sale</a>
        </div>
    </div>

    <div class="intro">
        <h2>Welcome to your Settings Centre</h2>
        <p>
            Customize your shop information, system appearance, receipt settings
            and inventory alerts from one place.
        </p>
    </div>

    @if(session('success'))
        <div class="success">✓ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error-summary">
            Please correct the highlighted errors before saving.
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST">
        @csrf

        <div class="card">
            <div class="section-heading">
                <div class="section-icon">🏪</div>
                <h2>Business Profile</h2>
            </div>

            <p class="description">
                Your business details will appear on your customer receipts.
            </p>

            <div class="form-grid">
                <div class="form-group">
                    <label for="shop_name">Shop Name</label>
                    <input id="shop_name" type="text" name="shop_name"
                        value="{{ old('shop_name', $setting->shop_name) }}" required>
                    @error('shop_name') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="text" name="phone"
                        value="{{ old('phone', $setting->phone) }}"
                        placeholder="Enter shop phone number">
                    @error('phone') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="shop_address">Shop Address</label>
                <input id="shop_address" type="text" name="shop_address"
                    value="{{ old('shop_address', $setting->shop_address) }}"
                    placeholder="Enter your shop address">
                @error('shop_address') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card">
            <div class="section-heading">
                <div class="section-icon">🎨</div>
                <h2>Appearance & Theme</h2>
            </div>

            <p class="description">
                Select a colour theme. The preview changes immediately.
            </p>

            <div class="theme-grid">
                @foreach($themes as $key => $item)
                    <div class="theme-option">
                        <input type="radio" id="theme_{{ $key }}"
                            name="theme" value="{{ $key }}"
                            {{ $theme === $key ? 'checked' : '' }}>

                        <label class="theme-label" for="theme_{{ $key }}">
                            <span class="theme-dot"
                                style="background:{{ $item['color'] }}"></span>
                            {{ $item['name'] }}
                        </label>
                    </div>
                @endforeach
            </div>

            @error('theme') <div class="error">{{ $message }}</div> @enderror

            <div class="note">
                Your selected theme will be saved as your system preference.
            </div>
        </div>

        <div class="card">
            <div class="section-heading">
                <div class="section-icon">🧾</div>
                <h2>Receipt Preferences</h2>
            </div>

            <p class="description">
                Configure the currency, paper size and message printed on receipts.
            </p>

            <div class="form-grid">
                <div class="form-group">
                    <label for="currency">Business Currency</label>
                    <select id="currency" name="currency" required>
                        <option value="NGN" {{ $currency === 'NGN' ? 'selected' : '' }}>Nigerian Naira (₦)</option>
                        <option value="USD" {{ $currency === 'USD' ? 'selected' : '' }}>US Dollar ($)</option>
                        <option value="GBP" {{ $currency === 'GBP' ? 'selected' : '' }}>British Pound (£)</option>
                        <option value="EUR" {{ $currency === 'EUR' ? 'selected' : '' }}>Euro (€)</option>
                    </select>
                    @error('currency') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="receipt_size">Receipt Paper Size</label>
                    <select id="receipt_size" name="receipt_size" required>
                        <option value="58mm" {{ old('receipt_size', $setting->receipt_size) === '58mm' ? 'selected' : '' }}>58mm Thermal Paper</option>
                        <option value="80mm" {{ old('receipt_size', $setting->receipt_size) === '80mm' ? 'selected' : '' }}>80mm Thermal Paper</option>
                        <option value="A4" {{ old('receipt_size', $setting->receipt_size) === 'A4' ? 'selected' : '' }}>A4 Paper</option>
                    </select>
                    @error('receipt_size') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="receipt_footer">Receipt Footer Message</label>
                <textarea id="receipt_footer" name="receipt_footer"
                    placeholder="Example: Thank you for your patronage!">{{ old('receipt_footer', $setting->receipt_footer ?? 'THANK YOU FOR YOUR PATRONAGE!') }}</textarea>
                @error('receipt_footer') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card">
            <div class="section-heading">
                <div class="section-icon">📦</div>
                <h2>Inventory Preferences</h2>
            </div>

            <p class="description">
                Decide when the system should identify products as low in stock.
            </p>

            <div class="form-group">
                <label for="low_stock_threshold">Low Stock Alert Threshold</label>
                <input id="low_stock_threshold" type="number"
                    name="low_stock_threshold" min="1" max="1000"
                    value="{{ old('low_stock_threshold', $setting->low_stock_threshold ?? 5) }}"
                    required>
                @error('low_stock_threshold') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="note">
                Example: If you set this to 5, products with 5 or fewer units
                remaining can be identified as low stock.
            </div>
        </div>

        <div class="save-area">
            <button type="submit" class="save-btn">SAVE ALL SETTINGS</button>
        </div>

    </form>


<div class="card">
    <div class="section-heading">
        <div class="section-icon">&#128274;</div>
        <h2>System Reset Security</h2>
    </div>

    <p class="description">
        Create a private four-digit PIN to protect the future
        business reset and owner handover process.
    </p>

    @if($setting->reset_pin_hash)
        <div class="note">
            A system reset PIN has already been configured.
            You can change it below after confirming your password.
        </div>
    @else
        <div class="note">
            No reset PIN has been configured yet.
            Please create one before using the system reset feature.
        </div>
    @endif

    <form action="{{ route('settings.reset-pin') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="reset_pin">New Four-Digit PIN</label>
                <input
                    id="reset_pin"
                    type="password"
                    name="reset_pin"
                    inputmode="numeric"
                    pattern="[0-9]{4}"
                    maxlength="4"
                    minlength="4"
                    placeholder="Enter 4 digits"
                    autocomplete="new-password"
                    required
                >
                @error('reset_pin')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="reset_pin_confirmation">Confirm PIN</label>
                <input
                    id="reset_pin_confirmation"
                    type="password"
                    name="reset_pin_confirmation"
                    inputmode="numeric"
                    pattern="[0-9]{4}"
                    maxlength="4"
                    minlength="4"
                    placeholder="Enter PIN again"
                    autocomplete="new-password"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label for="current_password">
                Your Current Administrator Password
            </label>
            <input
                id="current_password"
                type="password"
                name="current_password"
                placeholder="Enter your login password"
                autocomplete="current-password"
                required
            >
            @error('current_password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="save-area">
            <button type="submit" class="save-btn">
                SAVE RESET PIN
            </button>
        </div>
    </form>
</div>


    <div class="footer">
        B-REST POS · Provision Center Management
    </div>

</div>

<script>
    const themeColors = {
        green: '#15803d',
        red: '#dc2626',
        orange: '#ea580c',
        dark: '#64748b'
    };

    document.querySelectorAll('input[name="theme"]').forEach(function(input) {
        input.addEventListener('change', function() {
            document.body.classList.remove(
                'theme-green',
                'theme-red',
                'theme-orange',
                'theme-dark'
            );

            document.body.classList.add('theme-' + this.value);
        });
    });
</script>

</body>
</html>

