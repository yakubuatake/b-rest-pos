
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Management | B-REST POS</title>

    @php
        $salesSetting = \App\Models\Setting::first();
        $currentTheme = $salesSetting?->theme ?? 'green';
        $currency = $salesSetting?->currency ?? 'NGN';

        $currencySymbols = [
            'NGN' => '₦',
            'USD' => '$',
            'GBP' => '£',
            'EUR' => '€',
        ];

        $currencySymbol = $currencySymbols[$currency] ?? '₦';
    @endphp

    <style>
        * { box-sizing: border-box; }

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
            --shadow: 0 5px 20px rgba(0,0,0,.045);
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
            --shadow: 0 5px 20px rgba(0,0,0,.18);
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

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .top-header h1 {
            font-size: 29px;
            margin: 0;
            font-weight: 800;
            color: var(--text-main);
        }

        .top-header p {
            color: var(--text-muted);
            margin: 8px 0 0;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .header-label {
            background: var(--primary-light);
            color: var(--primary-text);
            padding: 9px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .panel {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 15px;
            margin-top: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .panel h2, .panel h3 {
            color: var(--text-main);
            margin-top: 0;
        }

        .panel h3 {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .section-description {
            color: var(--text-muted);
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .field {
            flex: 1;
            min-width: 180px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 13px;
            color: var(--text-main);
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--input-bg);
            color: var(--text-main);
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input::placeholder { color: var(--text-muted); opacity: .8; }

        input:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .customer-section {
            background: var(--primary-light);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .customer-section h3,
        .customer-section label {
            color: var(--primary-text);
        }

        .customer-section h3 { margin-bottom: 18px; }

        .customer-form {
            display: none;
            margin-top: 18px;
            padding: 20px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .customer-form h3 { color: var(--text-main); }

        .customer-help {
            color: var(--text-muted);
            font-size: 12px;
            margin-bottom: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn:hover { transform: translateY(-1px); }

        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-secondary { background: var(--primary-light); color: var(--primary-text); }
        .btn-neutral { background: #64748b; color: white; }
        .btn-danger { background: #dc2626; color: white; }
        .btn-settings { background: var(--primary); color: white; }
        .btn-settings:hover { background: var(--primary-hover); }

        .mode-button {
            padding: 11px 16px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--card-bg);
            color: var(--text-main);
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
        }

        .mode-button.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .total {
            background: var(--primary-light);
            color: var(--primary-text);
            padding: 20px;
            margin-top: 22px;
            border-radius: 11px;
            font-size: 22px;
            font-weight: bold;
            border-left: 5px solid var(--primary);
        }

        .cart-panel {
            margin-top: 28px;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--page-bg);
        }

        .cart-panel h3 { margin-bottom: 18px; }

        .table-wrapper { width: 100%; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: var(--table-head);
            color: var(--text-muted);
            padding: 14px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
            font-size: 13px;
        }

        tr:hover td { background: var(--table-hover); }

        .cart-total {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
            font-size: 19px;
            font-weight: bold;
            color: var(--text-main);
        }

        .cart-total strong {
            color: var(--primary);
            font-size: 25px;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .change-box {
            margin-top: 20px;
            padding: 17px;
            border-radius: 10px;
            background: var(--primary-light);
            color: var(--primary-text);
            font-size: 18px;
            font-weight: bold;
        }

        .complete-button {
            width: 100%;
            padding: 17px;
            margin-top: 22px;
            font-size: 15px;
            letter-spacing: .5px;
            background: var(--primary);
            color: white;
            border-radius: 10px;
        }

        .complete-button:hover { background: var(--primary-hover); }

        button:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        #saleMessage, #customerMessage {
            font-size: 13px;
            margin-top: 12px;
        }

        /* GUIDED SALES */

        .guided-wizard {
            display: none;
            margin-top: 25px;
            padding: 25px;
            background: var(--page-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        .guided-heading {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .guided-description {
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 22px;
        }

        .guided-progress {
            display: flex;
            gap: 7px;
            margin-bottom: 28px;
        }

        .guided-progress span {
            height: 6px;
            flex: 1;
            border-radius: 10px;
            background: var(--border);
        }

        .guided-progress span.active { background: var(--primary); }

        .guided-step { display: none; }
        .guided-step.active { display: block; animation: guidedFade .25s ease; }

        @keyframes guidedFade {
            from { opacity: 0; transform: translateY(7px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step-number {
            color: var(--primary);
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 9px;
            text-transform: uppercase;
        }

        .step-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .step-help {
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 22px;
        }

        .guided-field {
            max-width: 550px;
            margin-bottom: 20px;
        }

        .guided-field input,
        .guided-field select {
            font-size: 17px;
            padding: 16px;
        }

        .guided-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .guided-summary {
            background: var(--card-bg);
            border: 1px solid var(--border);
            padding: 18px;
            border-radius: 11px;
            max-width: 550px;
            margin-top: 15px;
        }

        .guided-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 9px 0;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .guided-summary-row:last-child { border-bottom: none; }

        .guided-subtotal {
            color: var(--primary);
            font-size: 23px;
            font-weight: 800;
        }

        .success-mark {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-light);
            color: var(--primary-text);
            font-size: 27px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .guided-hidden { display: none !important; }

        body.theme-dark .btn-danger { background: #991b1b; }

        @media (max-width: 750px) {
            body { padding: 15px; }
            .panel { padding: 18px; }
            .payment-grid { grid-template-columns: 1fr; }
            .top-header h1 { font-size: 24px; }
            .total { font-size: 19px; }
            .guided-wizard { padding: 18px; }
        }

        @media (max-width: 450px) {
            .header-actions { width: 100%; }
            .header-actions a,
            .header-actions button { flex: 1; }
            .field { min-width: 100%; }
        }
    </style>
</head>

<body class="theme-{{ $currentTheme }}">
    @include('partials.home-button')

<div class="container">

    <div class="top-header">
        <div>
            <h1>B-REST POS</h1>
            <p>Sales Management / New Transaction</p>
        </div>

        <div class="header-actions">
            <span class="header-label">NEW SALE</span>

            <button type="button" id="quickModeButton" class="mode-button active">
                Quick Cart
            </button>

            <button type="button" id="guidedModeButton" class="mode-button">
                Guided Sales
            </button>

            <a href="{{ route('settings.index') }}" class="btn btn-settings">
                ⚙ Shop Settings
            </a>
        </div>
    </div>

    <div class="panel">

        <h3>New Sale</h3>
        <p class="section-description">
            Select a customer, add products to the cart and complete payment.
        </p>

        <!-- CUSTOMER INFORMATION -->

        <div class="customer-section">

            <h3>Customer Information</h3>

            <label for="customer">Select Regular Customer</label>

            <select id="customer">
                <option value="">Walk-in Customer</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">
                        {{ $customer->name }} - {{ $customer->phone }}
                    </option>
                @endforeach
            </select>

            <br><br>

            <button type="button" onclick="showCustomerForm()" class="btn btn-primary">
                + Register New Customer
            </button>

            <p class="customer-help">
                Select a registered customer or continue as a walk-in customer.
            </p>

            <div id="customerForm" class="customer-form">
                <h3>Register New Customer</h3>

                <label for="newCustomerName">Customer Name</label>
                <input type="text" id="newCustomerName" placeholder="Enter customer name">

                <br><br>

                <label for="newCustomerPhone">Phone Number</label>
                <input type="text" id="newCustomerPhone" placeholder="Enter phone number">

                <br><br>

                <button type="button" onclick="saveCustomer()" class="btn btn-primary">
                    Save Customer
                </button>

                <button type="button" onclick="hideCustomerForm()" class="btn btn-neutral">
                    Cancel
                </button>

                <p id="customerMessage"></p>
            </div>
        </div>

        <!-- GUIDED SALES WIZARD -->

        <div id="guidedWizard" class="guided-wizard">

            <div class="guided-heading">Guided Sales Assistant</div>
            <p class="guided-description">
                Follow each step to add products to the customer's order.
            </p>

            <div class="guided-progress">
                <span class="active"></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>

            <!-- STEP 1 -->

            <div class="guided-step active" data-step="1">
                <div class="step-number">Step 1 of 5</div>
                <div class="step-title">Choose a product</div>
                <p class="step-help">Select the product the customer wants to buy.</p>

                <div class="guided-field">
                    <label for="guidedProduct">Available Products</label>
                    <select id="guidedProduct">
                        <option value="">Choose a product</option>
                        @foreach($products as $product)
                            <option
                                value="{{ $product->id }}"
                                data-price="{{ $product->selling_price }}"
                                data-stock="{{ $product->stock_quantity }}"
                            >
                                {{ $product->name }} — Stock: {{ $product->stock_quantity }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="guided-actions">
                    <button type="button" id="guidedNext1" class="btn btn-primary">
                        Next: Quantity →
                    </button>
                </div>
            </div>

            <!-- STEP 2 -->

            <div class="guided-step" data-step="2">
                <div class="step-number">Step 2 of 5</div>
                <div class="step-title">Enter quantity</div>
                <p class="step-help">How many units of this product does the customer want?</p>

                <div class="guided-field">
                    <label for="guidedQuantity">Quantity</label>
                    <input type="number" id="guidedQuantity" min="1" step="1" value="1">
                </div>

                <div class="guided-actions">
                    <button type="button" id="guidedBack2" class="btn btn-neutral">
                        ← Back
                    </button>
                    <button type="button" id="guidedNext2" class="btn btn-primary">
                        Next: Unit Price →
                    </button>
                </div>
            </div>

            <!-- STEP 3 -->

            <div class="guided-step" data-step="3">
                <div class="step-number">Step 3 of 5</div>
                <div class="step-title">Confirm unit selling price</div>
                <p class="step-help">
                    Enter the selling price for ONE unit. You can change it if necessary.
                </p>

                <div class="guided-field">
                    <label for="guidedPrice">Unit Selling Price ({{ $currency }})</label>
                    <input type="number" id="guidedPrice" min="0" step="0.01" placeholder="Enter unit price">
                </div>

                <div class="guided-summary">
                    <div class="guided-summary-row">
                        <span>Quantity</span>
                        <strong id="guidedSummaryQuantity">1</strong>
                    </div>
                    <div class="guided-summary-row">
                        <span>Price per unit</span>
                        <strong>{{ $currencySymbol }}<span id="guidedSummaryPrice">0.00</span></strong>
                    </div>
                    <div class="guided-summary-row">
                        <span>Product subtotal</span>
                        <strong class="guided-subtotal">
                            {{ $currencySymbol }}<span id="guidedSubtotal">0.00</span>
                        </strong>
                    </div>
                </div>

                <div class="guided-actions">
                    <button type="button" id="guidedBack3" class="btn btn-neutral">
                        ← Back
                    </button>
                    <button type="button" id="guidedAdd" class="btn btn-primary">
                        + Add Product to Cart
                    </button>
                </div>
            </div>

            <!-- STEP 4 -->

            <div class="guided-step" data-step="4">
                <div class="success-mark">✓</div>
                <div class="step-title">Product added successfully!</div>
                <p class="step-help">
                    The product has been added to the shopping cart.
                    What would you like to do next?
                </p>

                <div class="guided-actions">
                    <button type="button" id="guidedAnother" class="btn btn-secondary">
                        + Add Another Product
                    </button>

                    <button type="button" id="guidedReview" class="btn btn-primary">
                        Review Order →
                    </button>
                </div>
            </div>

            <!-- STEP 5 -->

            <div class="guided-step" data-step="5">
                <div class="step-number">Step 5 of 5</div>
                <div class="step-title">Review and complete order</div>
                <p class="step-help">
                    Check the shopping cart below, then enter payment details.
                </p>

                <div class="guided-actions">
                    <button type="button" id="guidedAnotherFromReview" class="btn btn-secondary">
                        + Add More Products
                    </button>

                    <button type="button" id="guidedQuickMode" class="btn btn-neutral">
                        Switch to Quick Cart
                    </button>
                </div>
            </div>

        </div>

        <!-- QUICK CART PRODUCT ENTRY -->

        <div id="quickProductEntry">

            <h3>Product Selection</h3>

            <div class="form-row">

                <div class="field">
                    <label for="productSearch">Search Product</label>
                    <input
                        type="text"
                        id="productSearch"
                        placeholder="Type product name..."
                        oninput="filterProducts()"
                    >

                    <br><br>

                    <label for="product">Select Product</label>

                    <select id="product" onchange="selectProduct()">
                        <option value="">Choose product</option>

                        @foreach($products as $product)
                            <option
                                value="{{ $product->id }}"
                                data-price="{{ $product->selling_price }}"
                                data-stock="{{ $product->stock_quantity }}"
                            >
                                {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="price">Unit Price ({{ $currency }})</label>
                    <input
                        type="number"
                        id="price"
                        min="0"
                        step="0.01"
                        oninput="manualPriceChanged()"
                        placeholder="Enter price"
                    >
                </div>

                <div class="field">
                    <label for="quantity">Quantity</label>
                    <input
                        type="number"
                        id="quantity"
                        min="1"
                        value="1"
                        oninput="calculateTotal()"
                    >
                </div>

            </div>

            <div class="total">
                Total: {{ $currencySymbol }}<span id="total">0.00</span>
            </div>

            <button type="button" onclick="addToCart()" class="btn btn-primary">
                + Add to Sale
            </button>

        </div>

        <!-- SHOPPING CART -->

        <div id="cartPanel" class="cart-panel">

            <h3>Shopping Cart</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="cartItems">
                        <tr>
                            <td colspan="5">No products added yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="cart-total">
                Grand Total:
                <strong>
                    {{ $currencySymbol }}<span id="grandTotal">0.00</span>
                </strong>
            </div>

        </div>

    </div>

    <!-- PAYMENT DETAILS -->

    <div class="panel" id="paymentPanel">

        <h3>Payment Details</h3>

        <div class="payment-grid">
            <div>
                <label for="paidAmount">Amount Paid ({{ $currency }})</label>
                <input
                    type="number"
                    id="paidAmount"
                    min="0"
                    step="0.01"
                    placeholder="Enter amount paid"
                >
            </div>

            <div>
                <label for="paymentMethod">Payment Method</label>
                <select id="paymentMethod">
                    <option value="cash">Cash</option>
                    <option value="transfer">Bank Transfer</option>
                    <option value="pos">POS</option>
                </select>
            </div>
        </div>

        <div class="change-box">
            Change:
            {{ $currencySymbol }}<span id="changeAmount">0.00</span>
        </div>

        <div id="saleMessage"></div>

        <button
            type="button"
            id="completeSaleButton"
            onclick="completeSale()"
            class="btn complete-button"
        >
            COMPLETE SALE
        </button>

    </div>

</div>

<script>

const CURRENCY_SYMBOL = @json($currencySymbol);

// ===================================
// CUSTOMER REGISTRATION
// ===================================

function showCustomerForm() {
    document.getElementById('customerForm').style.display = 'block';
}

function hideCustomerForm() {
    document.getElementById('customerForm').style.display = 'none';
}

async function saveCustomer() {
    const name = document.getElementById('newCustomerName').value.trim();
    const phone = document.getElementById('newCustomerPhone').value.trim();
    const message = document.getElementById('customerMessage');

    if (!name) {
        message.style.color = '#dc2626';
        message.textContent = 'Please enter the customer name.';
        return;
    }

    try {
        const response = await fetch(@json(url('/customers')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name: name, phone: phone })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Could not register customer.');
        }

        const customer = result.customer;
        const select = document.getElementById('customer');
        const option = document.createElement('option');

        option.value = customer.id;
        option.textContent = customer.name + ' - ' + (customer.phone || '');

        select.appendChild(option);
        select.value = customer.id;

        message.style.color = '#16a34a';
        message.textContent = 'Customer registered successfully!';

        document.getElementById('newCustomerName').value = '';
        document.getElementById('newCustomerPhone').value = '';

        setTimeout(() => {
            hideCustomerForm();
            message.textContent = '';
        }, 1200);

    } catch (error) {
        message.style.color = '#dc2626';
        message.textContent = error.message;
    }
}


// ===================================
// PRODUCT SEARCH
// ===================================

function filterProducts() {
    const search = document.getElementById('productSearch').value.toLowerCase();
    const productSelect = document.getElementById('product');
    const options = productSelect.options;

    productSelect.value = '';
    document.getElementById('price').value = '';
    document.getElementById('price').dataset.edited = '';

    for (let i = 1; i < options.length; i++) {
        const productName = options[i].textContent.toLowerCase();
        options[i].hidden = !productName.includes(search);
    }

    calculateTotal();
}


// ===================================
// PRODUCT PRICE AND TOTAL
// ===================================

function selectProduct() {
    const priceInput = document.getElementById('price');
    priceInput.dataset.edited = '';
    calculateTotal();
}

function manualPriceChanged() {
    document.getElementById('price').dataset.edited = 'true';
    calculateTotal();
}

function calculateTotal() {
    const product = document.getElementById('product');
    const selected = product.options[product.selectedIndex];
    const priceInput = document.getElementById('price');
    const quantityInput = document.getElementById('quantity');

    if (selected && selected.dataset.price && !priceInput.dataset.edited) {
        priceInput.value = selected.dataset.price;
    }

    const price = Number(priceInput.value) || 0;
    const quantity = Number(quantityInput.value) || 0;

    document.getElementById('total').textContent =
        (price * quantity).toFixed(2);
}


// ===================================
// CART MANAGEMENT
// ===================================

let cart = [];

function addToCart() {
    const product = document.getElementById('product');
    const selected = product.options[product.selectedIndex];
    const productId = product.value;

    if (!productId) {
        alert('Please select a product.');
        return false;
    }

    const productName = selected.textContent.trim();
    const price = Number(document.getElementById('price').value);
    const quantity = Number(document.getElementById('quantity').value);
    const stock = Number(selected.dataset.stock);

    if (!Number.isFinite(price) || price <= 0) {
        alert('Please enter a valid price.');
        return false;
    }

    if (!Number.isInteger(quantity) || quantity <= 0) {
        alert('Please enter a valid quantity.');
        return false;
    }

    // Check all quantities of this product already in the cart.
    const alreadyInCart = cart
        .filter(item => item.productId === productId)
        .reduce((sum, item) => sum + item.quantity, 0);

    if (alreadyInCart + quantity > stock) {
        alert('Not enough stock available! Remaining stock: ' +
            Math.max(0, stock - alreadyInCart));
        return false;
    }

    const existing = cart.find(item =>
        item.productId === productId && item.price === price
    );

    if (existing) {
        existing.quantity += quantity;
    } else {
        cart.push({
            productId,
            productName,
            price,
            quantity,
            stock
        });
    }

    renderCart();

    document.getElementById('quantity').value = 1;
    document.getElementById('price').dataset.edited = '';

    calculateTotal();
    updateChange();

    return true;
}


function renderCart() {
    const cartItems = document.getElementById('cartItems');
    const grandTotal = document.getElementById('grandTotal');

    cartItems.innerHTML = '';

    if (cart.length === 0) {
        cartItems.innerHTML =
            '<tr><td colspan="5">No products added yet.</td></tr>';
    }

    let total = 0;

    cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;
        total += subtotal;

        const row = document.createElement('tr');

        const values = [
            item.productName,
            CURRENCY_SYMBOL + item.price.toFixed(2),
            item.quantity,
            CURRENCY_SYMBOL + subtotal.toFixed(2)
        ];

        values.forEach(value => {
            const cell = document.createElement('td');
            cell.textContent = value;
            row.appendChild(cell);
        });

        const actionCell = document.createElement('td');
        const removeButton = document.createElement('button');

        removeButton.textContent = 'Remove';
        removeButton.className = 'btn btn-danger';
        removeButton.type = 'button';

        removeButton.onclick = function () {
            removeFromCart(index);
        };

        actionCell.appendChild(removeButton);
        row.appendChild(actionCell);
        cartItems.appendChild(row);
    });

    grandTotal.textContent = total.toFixed(2);
    updateChange();
}


function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}


// ===================================
// PAYMENT AND CHANGE
// ===================================

function updateChange() {
    const paid = Number(document.getElementById('paidAmount').value) || 0;

    const total = cart.reduce(
        (sum, item) => sum + item.price * item.quantity,
        0
    );

    document.getElementById('changeAmount').textContent =
        Math.max(0, paid - total).toFixed(2);
}

document.getElementById('paidAmount').addEventListener('input', updateChange);


// ===================================
// GUIDED SALES MODE
// ===================================

const quickModeButton = document.getElementById('quickModeButton');
const guidedModeButton = document.getElementById('guidedModeButton');
const guidedWizard = document.getElementById('guidedWizard');
const quickProductEntry = document.getElementById('quickProductEntry');
const cartPanel = document.getElementById('cartPanel');
const paymentPanel = document.getElementById('paymentPanel');

let currentGuidedStep = 1;

function setGuidedStep(step) {
    currentGuidedStep = step;

    document.querySelectorAll('.guided-step').forEach(element => {
        element.classList.toggle(
            'active',
            Number(element.dataset.step) === step
        );
    });

    document.querySelectorAll('.guided-progress span').forEach((element, index) => {
        element.classList.toggle('active', index < step);
    });

    // Cart and payment are shown when the customer reaches the review step.
    const showOrder = step === 5;

    cartPanel.style.display = showOrder ? 'block' : 'none';
    paymentPanel.style.display = showOrder ? 'block' : 'none';

    if (showOrder) {
        renderCart();
        paymentPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function setSalesMode(mode) {
    const guided = mode === 'guided';

    guidedWizard.style.display = guided ? 'block' : 'none';
    quickProductEntry.style.display = guided ? 'none' : 'block';

    quickModeButton.classList.toggle('active', !guided);
    guidedModeButton.classList.toggle('active', guided);

    if (guided) {
        setGuidedStep(1);
        guidedWizard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
        cartPanel.style.display = 'block';
        paymentPanel.style.display = 'block';
    }
}

quickModeButton.addEventListener('click', () => {
    setSalesMode('quick');
});

guidedModeButton.addEventListener('click', () => {
    setSalesMode('guided');
});

document.getElementById('guidedQuickMode').addEventListener('click', () => {
    setSalesMode('quick');
});

function updateGuidedSummary() {
    const price = Number(document.getElementById('guidedPrice').value) || 0;
    const quantity = Number(document.getElementById('guidedQuantity').value) || 0;

    document.getElementById('guidedSummaryQuantity').textContent = quantity;
    document.getElementById('guidedSummaryPrice').textContent = price.toFixed(2);
    document.getElementById('guidedSubtotal').textContent =
        (price * quantity).toFixed(2);
}

// Step 1: Select product.
document.getElementById('guidedNext1').addEventListener('click', () => {
    const guidedProduct = document.getElementById('guidedProduct');
    const productId = guidedProduct.value;

    if (!productId) {
        alert('Please select a product first.');
        return;
    }

    const sourceProduct = document.getElementById('product');
    sourceProduct.value = productId;
    selectProduct();

    const selected = guidedProduct.options[guidedProduct.selectedIndex];

    document.getElementById('guidedPrice').value = selected.dataset.price;
    document.getElementById('guidedQuantity').value = 1;

    updateGuidedSummary();
    setGuidedStep(2);
});

// Step 2: Go back.
document.getElementById('guidedBack2').addEventListener('click', () => {
    setGuidedStep(1);
});

// Step 2: Validate quantity and stock.
document.getElementById('guidedNext2').addEventListener('click', () => {
    const quantity = Number(document.getElementById('guidedQuantity').value);
    const productId = document.getElementById('guidedProduct').value;
    const guidedProduct = document.getElementById('guidedProduct');
    const selected = guidedProduct.options[guidedProduct.selectedIndex];
    const stock = Number(selected.dataset.stock);

    const alreadyInCart = cart
        .filter(item => item.productId === productId)
        .reduce((sum, item) => sum + item.quantity, 0);

    if (!Number.isInteger(quantity) || quantity < 1) {
        alert('Please enter a valid whole-number quantity.');
        return;
    }

    if (quantity + alreadyInCart > stock) {
        alert('Not enough stock available. Remaining stock: ' +
            Math.max(0, stock - alreadyInCart));
        return;
    }

    updateGuidedSummary();
    setGuidedStep(3);
});

// Step 3: Go back.
document.getElementById('guidedBack3').addEventListener('click', () => {
    setGuidedStep(2);
});

// Update subtotal as price or quantity changes.
document.getElementById('guidedQuantity').addEventListener('input', updateGuidedSummary);
document.getElementById('guidedPrice').addEventListener('input', updateGuidedSummary);

// Step 3: Add product.
document.getElementById('guidedAdd').addEventListener('click', () => {
    const guidedProduct = document.getElementById('guidedProduct');
    const productId = guidedProduct.value;
    const selected = guidedProduct.options[guidedProduct.selectedIndex];

    const quantity = Number(document.getElementById('guidedQuantity').value);
    const price = Number(document.getElementById('guidedPrice').value);
    const stock = Number(selected.dataset.stock);

    if (!productId) {
        alert('Please select a product.');
        setGuidedStep(1);
        return;
    }

    if (!Number.isFinite(price) || price <= 0) {
        alert('Please enter a valid unit selling price.');
        return;
    }

    if (!Number.isInteger(quantity) || quantity < 1) {
        alert('Please enter a valid whole-number quantity.');
        return;
    }

    const alreadyInCart = cart
        .filter(item => item.productId === productId)
        .reduce((sum, item) => sum + item.quantity, 0);

    if (quantity + alreadyInCart > stock) {
        alert('Not enough stock available. Remaining stock: ' +
            Math.max(0, stock - alreadyInCart));
        return;
    }

    // Send the guided values through the existing cart function.
    document.getElementById('product').value = productId;
    document.getElementById('price').value = price;
    document.getElementById('price').dataset.edited = 'true';
    document.getElementById('quantity').value = quantity;

    const added = addToCart();

    if (added) {
        setGuidedStep(4);
    }
});

// Step 4: Add another product.
document.getElementById('guidedAnother').addEventListener('click', () => {
    document.getElementById('guidedProduct').value = '';
    document.getElementById('guidedQuantity').value = 1;
    document.getElementById('guidedPrice').value = '';
    updateGuidedSummary();
    setGuidedStep(1);
});

// Step 4: Review order.
document.getElementById('guidedReview').addEventListener('click', () => {
    if (cart.length === 0) {
        alert('Please add at least one product first.');
        return;
    }

    setGuidedStep(5);
});

// Step 5: Add more products.
document.getElementById('guidedAnotherFromReview').addEventListener('click', () => {
    document.getElementById('guidedProduct').value = '';
    document.getElementById('guidedQuantity').value = 1;
    document.getElementById('guidedPrice').value = '';
    updateGuidedSummary();
    setGuidedStep(1);
});


// ===================================
// COMPLETE SALE
// ===================================

async function completeSale() {
    if (cart.length === 0) {
        alert('Please add a product first.');
        return;
    }

    const paid = Number(document.getElementById('paidAmount').value);

    const total = cart.reduce(
        (sum, item) => sum + item.price * item.quantity,
        0
    );

    if (!Number.isFinite(paid) || paid < total) {
        alert('Amount paid is not enough.');
        return;
    }

    const receiptWindow = window.open('about:blank', '_blank');
    const button = document.getElementById('completeSaleButton');

    button.disabled = true;
    button.textContent = 'Processing...';

    try {
        const salesUrl = @json(url('/sales'));

        const response = await fetch(salesUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                customer_id: document.getElementById('customer').value || null,

                items: cart.map(item => ({
                    product_id: item.productId,
                    quantity: item.quantity,
                    price: item.price
                })),

                paid_amount: paid,

                payment_method: document.getElementById('paymentMethod').value
            })
        });

        const result = await response.json();

        if (!response.ok) {
            const errors = result.errors
                ? Object.values(result.errors).flat().join('\n')
                : result.message;

            throw new Error(errors || 'Sale could not be completed.');
        }

        if (receiptWindow) {
            receiptWindow.location.href =
                salesUrl + '/' + result.sale_id + '/receipt';
        } else {
            alert('Receipt tab was blocked. Please allow pop-ups.');
        }

        window.location.reload();

    } catch (error) {
        if (receiptWindow) {
            receiptWindow.close();
        }

        alert(error.message);

    } finally {
        button.disabled = false;
        button.textContent = 'COMPLETE SALE';
    }
}

</script>

</body>
</html>

