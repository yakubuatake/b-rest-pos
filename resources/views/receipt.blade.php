
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Receipt</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }

        .receipt {
            background: white;
            width: 320px;
            max-width: 100%;
            margin: auto;
            padding: 20px;
            box-sizing: border-box;
        }

        .center { text-align: center; }

        .line {
            border-top: 1px dashed #333;
            margin: 12px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 7px 2px;
            text-align: left;
        }

        .right { text-align: right; }

        .summary {
            display: flex;
            justify-content: space-between;
            margin: 9px 0;
            font-size: 14px;
        }

        .grand-total {
            font-size: 19px;
            font-weight: bold;
        }

        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 12px 25px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .receipt {
                width: 100%;
                margin: 0;
                padding: 5px;
            }

            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>
    @include('partials.home-button')

<div class="receipt">

    <div class="center">
        <h2>B-REST PROVISION CENTER</h2>
        <p>Shop Address Here</p>
        <h3>SALES RECEIPT</h3>
    </div>

    <div class="line"></div>

    <p>Invoice: {{ $sale->invoice_number }}</p>
    <p>Date: {{ $sale->created_at->format('d/m/Y h:i A') }}</p>

    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th class="right">Amount</th>
            </tr>
        </thead>

        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="right">
                        &#8358;{{ number_format($item->subtotal, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="line"></div>

    <div class="summary">
        <span>Total</span>
        <strong>&#8358;{{ number_format($sale->total_amount, 2) }}</strong>
    </div>

    <div class="summary">
        <span>Amount Paid</span>
        <span>&#8358;{{ number_format($sale->paid_amount, 2) }}</span>
    </div>

    <div class="summary">
        <span>Change</span>
        <strong>&#8358;{{ number_format($sale->change_amount, 2) }}</strong>
    </div>

    <div class="summary">
        <span>Payment</span>
        <span>{{ strtoupper($sale->payment_method) }}</span>
    </div>

    <div class="line"></div>

    <div class="center">
        <h3>THANK YOU!</h3>
        <p>Please come again.</p>
    </div>

</div>

<button class="print-btn" onclick="window.print()">
    PRINT RECEIPT
</button>

</body>
</html>

