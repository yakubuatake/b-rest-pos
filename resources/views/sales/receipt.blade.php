
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $sale->invoice_number }} | B-REST POS</title>

    @php
        $currency = match($setting->currency ?? 'NGN') {
            'USD' => '$',
            'GBP' => '£',
            'EUR' => '€',
            default => '₦',
        };

        $receiptSize = $setting->receipt_size ?? '80mm';

        $shopName = $setting->shop_name ?? 'B-REST PROVISION CENTER';
        $shopAddress = $setting->shop_address ?? '';
        $shopPhone = $setting->phone ?? '';
        $footerText = $setting->receipt_footer ?? 'THANK YOU FOR YOUR PATRONAGE!';
    @endphp

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 12px;
            background: #edf1f5;
            color: #202b36;
            font-family: Arial, Helvetica, sans-serif;
        }

        .receipt {
            width: {{ $receiptSize === 'A4' ? '720px' : ($receiptSize === '58mm' ? '220px' : '320px') }};
            max-width: 100%;
            margin: auto;
            padding: 24px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 35px rgba(0,0,0,.10);
        }

        .brand {
            text-align: center;
            padding-bottom: 14px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 9px;
            border-radius: 12px;
            background: #14532d;
            color: white;
            font-size: 21px;
            font-weight: 900;
        }

        .shop-name {
            font-size: 19px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin: 0 0 7px;
            color: #14532d;
            overflow-wrap: anywhere;
        }

        .shop-info {
            margin: 3px 0;
            color: #555;
            font-size: 11px;
            line-height: 1.5;
        }

        .receipt-heading {
            text-align: center;
            margin: 14px 0 4px;
            font-size: 13px;
            font-weight: 900;
            letter-spacing: 2px;
            color: #14532d;
        }

        .receipt-subtitle {
            text-align: center;
            font-size: 10px;
            color: #777;
            margin: 0;
        }

        .divider {
            border-top: 1px dashed #aaa;
            margin: 13px 0;
        }

        .details {
            font-size: 11px;
            line-height: 1.7;
        }

        .details p {
            margin: 2px 0;
            overflow-wrap: anywhere;
        }

        .section-title {
            font-size: 10px;
            font-weight: 900;
            color: #14532d;
            letter-spacing: .6px;
            margin-bottom: 6px;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .products-table th {
            padding: 8px 3px;
            text-align: left;
            background: #edf5ef;
            color: #14532d;
            font-size: 9px;
            text-transform: uppercase;
        }

        .products-table td {
            padding: 9px 3px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .right {
            text-align: right !important;
        }

        .center {
            text-align: center !important;
        }

        .product-name {
            font-weight: 700;
        }

        .product-unit-price {
            display: block;
            font-size: 9px;
            color: #777;
            margin-top: 3px;
            font-weight: normal;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 9px 0;
            font-size: 11px;
        }

        .summary-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .grand-total {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            align-items: center;
            padding: 12px;
            margin: 13px 0;
            border-radius: 7px;
            background: #14532d;
            color: white;
            font-size: 14px;
            font-weight: 900;
        }

        .grand-total span:last-child {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .payment-method {
            background: #f1f5f2;
            padding: 9px;
            border-radius: 6px;
            text-align: center;
            font-size: 11px;
            margin-top: 12px;
        }

        .thank-you {
            text-align: center;
            color: #14532d;
            font-size: 13px;
            font-weight: 900;
            line-height: 1.5;
            margin: 17px 0 6px;
            overflow-wrap: anywhere;
        }

        .footer {
            text-align: center;
            font-size: 10px;
            color: #777;
            line-height: 1.5;
            margin: 4px 0;
        }

        .receipt-bottom {
            text-align: center;
            font-size: 9px;
            color: #999;
            margin-top: 14px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .print-button,
        .back-button {
            flex: 1;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 13px 10px;
            border: none;
            border-radius: 8px;
            background: #14532d;
            color: white;
            text-decoration: none;
            font-weight: 800;
            font-size: 12px;
            cursor: pointer;
        }

        .back-button {
            background: #64748b;
        }

        @media print {
            @page {
                size:
                    @if($receiptSize === '58mm')
                        58mm auto;
                    @elseif($receiptSize === 'A4')
                        A4 portrait;
                    @else
                        80mm auto;
                    @endif
                margin: 3mm;
            }

            body {
                background: white;
                padding: 0;
                margin: 0;
            }

            .receipt {
                width: 100%;
                max-width: none;
                padding: 2mm;
                margin: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .actions {
                display: none !important;
            }

            .grand-total {
                background: #14532d !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .brand-icon {
                background: #14532d !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .products-table th {
                background: #edf5ef !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .payment-method {
                background: #f1f5f2 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    @include('partials.home-button')

<div class="receipt">

    <!-- SHOP BRANDING -->
    <div class="brand">

        <div class="brand-icon">B</div>

        <h2 class="shop-name">
            {{ $shopName }}
        </h2>

        @if($shopAddress)
            <p class="shop-info">
                {{ $shopAddress }}
            </p>
        @endif

        @if($shopPhone)
            <p class="shop-info">
                Phone: {{ $shopPhone }}
            </p>
        @endif

        <h3 class="receipt-heading">SALES RECEIPT</h3>

        <p class="receipt-subtitle">
            Official transaction receipt
        </p>

    </div>

    <div class="divider"></div>


    <!-- INVOICE DETAILS -->
    <div class="details">

        <p>
            <strong>Invoice No:</strong>
            {{ $sale->invoice_number }}
        </p>

        <p>
            <strong>Date:</strong>
            {{ $sale->created_at->timezone('Africa/Lagos')->format('d M Y') }}
        </p>

        <p>
            <strong>Time:</strong>
            {{ $sale->created_at->timezone('Africa/Lagos')->format('h:i:s A') }} WAT
        </p>

    </div>

    <div class="divider"></div>


    <!-- CUSTOMER DETAILS -->
    <div class="details">

        <div class="section-title">
            CUSTOMER INFORMATION
        </div>

        <p>
            <strong>Name:</strong>
            {{ $sale->customer->name ?? 'Walk-in Customer' }}
        </p>

        @if($sale->customer && $sale->customer->phone)
            <p>
                <strong>Phone:</strong>
                {{ $sale->customer->phone }}
            </p>
        @endif

    </div>

    <div class="divider"></div>


    <!-- PURCHASED PRODUCTS -->
    <div class="section-title">
        PURCHASE DETAILS
    </div>

    <table class="products-table">

        <thead>
            <tr>
                <th>Item</th>
                <th class="center">Qty</th>
                <th class="right">Amount</th>
            </tr>
        </thead>

        <tbody>

            @foreach($sale->items as $item)

                <tr>

                    <td>
                        <span class="product-name">
                            {{ $item->product->name ?? 'Product' }}
                        </span>

                        <span class="product-unit-price">
                            {{ $currency }}{{ number_format($item->quantity > 0 ? $item->subtotal / $item->quantity : 0, 2) }} each
                        </span>
                    </td>

                    <td class="center">
                        {{ $item->quantity }}
                    </td>

                    <td class="right">
                        {{ $currency }}{{ number_format($item->subtotal, 2) }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <div class="divider"></div>


    <!-- PAYMENT SUMMARY -->
    <div class="section-title">
        PAYMENT SUMMARY
    </div>

    <div class="summary-row">
        <span>Subtotal</span>
        <strong>
            {{ $currency }}{{ number_format($sale->total_amount, 2) }}
        </strong>
    </div>

    <div class="grand-total">
        <span>TOTAL</span>

        <span>
            {{ $currency }}{{ number_format($sale->total_amount, 2) }}
        </span>
    </div>

    <div class="summary-row">
        <span>Amount Paid</span>

        <strong>
            {{ $currency }}{{ number_format($sale->paid_amount, 2) }}
        </strong>
    </div>

    <div class="summary-row">
        <span>Change</span>

        <strong>
            {{ $currency }}{{ number_format($sale->change_amount, 2) }}
        </strong>
    </div>

    <div class="payment-method">
        PAYMENT METHOD:
        <strong>{{ strtoupper($sale->payment_method) }}</strong>
    </div>

    <div class="divider"></div>


    <!-- FOOTER -->
    <h3 class="thank-you">
        {{ $footerText }}
    </h3>

    <p class="footer">
        We appreciate your business.
    </p>

    <p class="receipt-bottom">
        B-REST PROVISION CENTER
    </p>


    <!-- ACTION BUTTONS -->
    <div class="actions">

        <a href="{{ route('sales.history') }}" class="back-button">
            BACK
        </a>

        <button class="print-button" onclick="window.print()">
            PRINT RECEIPT
        </button>

    </div>

</div>

</body>
</html>

