<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $products = Product::where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('name')->get();

        return view('sales.index', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0.01',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer,pos',
        ]);

        $sale = DB::transaction(function () use ($validated) {

            $total = 0;
            $saleItems = [];
            $productQuantities = [];

            // Combine duplicate product quantities.
            foreach ($validated['items'] as $item) {

                $productId = (int) $item['product_id'];

                if (!isset($productQuantities[$productId])) {
                    $productQuantities[$productId] = 0;
                }

                $productQuantities[$productId] += (int) $item['quantity'];
            }

            // Lock selected products.
            $products = Product::whereIn('id', array_keys($productQuantities))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Prepare sale items and calculate total.
            foreach ($validated['items'] as $item) {

                $productId = (int) $item['product_id'];
                $product = $products->get($productId);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => ['A selected product could not be found.'],
                    ]);
                }

                $quantity = (int) $item['quantity'];

                $subtotal = (float) $item['price'] * $quantity;
                $total += $subtotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $item['price'],
                    'cost_price' => $product->cost_price,
                    'subtotal' => $subtotal,
                ];
            }

            // Verify available stock.
            foreach ($productQuantities as $productId => $quantity) {

                $product = $products->get($productId);

                if ($product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => [
                            $product->name . ' does not have enough stock. Available stock: '
                            . $product->stock_quantity
                        ],
                    ]);
                }
            }

            // Verify payment.
            if ($validated['paid_amount'] < $total) {
                throw ValidationException::withMessages([
                    'paid_amount' => ['Payment is less than the total amount.'],
                ]);
            }

            // Create sale.
            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
                'customer_id' => $validated['customer_id'] ?? null,
                'total_amount' => $total,
                'paid_amount' => $validated['paid_amount'],
                'change_amount' => $validated['paid_amount'] - $total,
                'payment_method' => $validated['payment_method'],
            ]);

            // Save sale items.
            foreach ($saleItems as $item) {

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'cost_price' => $item['cost_price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // Deduct stock and record stock movements.
            foreach ($productQuantities as $productId => $quantity) {

                $product = $products->get($productId);

                $product->decrement('stock_quantity', $quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'quantity' => $quantity,
                    'reason' => 'Sale - ' . $sale->invoice_number,
                    'unit_cost' => $product->cost_price,
                ]);
            }

            return $sale;
        });

        return response()->json([
            'success' => true,
            'message' => 'Sale completed successfully.',
            'sale_id' => $sale->id,
            'invoice_number' => $sale->invoice_number,
            'total_amount' => $sale->total_amount,
            'paid_amount' => $sale->paid_amount,
            'change_amount' => $sale->change_amount,
        ]);
    }

    public function receipt($id)
    {
        $sale = Sale::with('items.product', 'customer')->findOrFail($id);

        $setting = \App\Models\Setting::first();

        return view('sales.receipt', compact('sale', 'setting'));
    }

    public function history(Request $request)
    {
        $search = $request->input('search');
        $date = $request->input('date');

        $totalRevenue = Sale::whereNull('cancelled_at')
            ->sum('total_amount');

        $todaySales = Sale::whereNull('cancelled_at')
            ->whereDate('created_at', today())
            ->count();

        $todayRevenue = Sale::whereNull('cancelled_at')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $paymentBreakdown = Sale::whereNull('cancelled_at')
            ->select(
                'payment_method',
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $sales = Sale::with('customer', 'cancelledBy')
            ->when($search, function ($query, $search) {
                $query->where(
                    'invoice_number',
                    'like',
                    '%' . $search . '%'
                );
            })
            ->when($date, function ($query, $date) {
                $query->whereDate('created_at', $date);
            })
            ->latest()
            ->get();

        return view('sales.history', compact(
            'sales',
            'search',
            'date',
            'totalRevenue',
            'todaySales',
            'todayRevenue',
            'paymentBreakdown'
        ));
    }

    /**
     * Cancel a sale and restore its products to stock.
     * This action is restricted to administrators by the route middleware.
     */
    public function cancel(Request $request, $id)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($id, $validated) {

            $sale = Sale::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent cancelling the same sale twice.
            if ($sale->cancelled_at !== null) {
                throw ValidationException::withMessages([
                    'sale' => ['This sale has already been cancelled.'],
                ]);
            }

            $items = $sale->items()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'sale' => ['This sale has no items to restore.'],
                ]);
            }

            // Calculate quantities to restore for each product.
            $quantities = [];

            foreach ($items as $item) {

                $productId = (int) $item->product_id;

                $quantities[$productId] =
                    ($quantities[$productId] ?? 0) + (int) $item->quantity;
            }

            // Lock products before restoring stock.
            $products = Product::whereIn('id', array_keys($quantities))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($quantities as $productId => $quantity) {

                $product = $products->get($productId);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'sale' => ['A product from this sale could not be found.'],
                    ]);
                }

                // Restore product stock.
                $product->increment('stock_quantity', $quantity);

                // Record returned stock.
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $quantity,
                    'reason' => 'Cancelled Sale - ' . $sale->invoice_number,
                    'unit_cost' => $product->cost_price,
                ]);
            }

            // Record cancellation details without deleting the sale.
            $sale->update([
                'cancelled_at' => now(),
                'cancelled_by' => auth()->id(),
                'cancellation_reason' => $validated['cancellation_reason'],
            ]);
        });

        return redirect()
            ->route('sales.history')
            ->with('success', 'Sale cancelled successfully. Stock has been restored.');
    }
}