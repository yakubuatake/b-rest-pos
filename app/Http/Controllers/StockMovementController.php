<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
{
    $products = Product::orderBy('name')->get();

    $movements = StockMovement::with('product')
        ->latest()
        ->get();

    // Stock overview statistics
    $totalProducts = Product::count();

    $totalStock = Product::sum('stock_quantity');

    $lowStockProducts = Product::whereBetween(
        'stock_quantity',
        [1, 5]
    )->count();

    $outOfStockProducts = Product::where(
        'stock_quantity',
        '<=',
        0
    )->count();

    $totalMovements = StockMovement::count();

    return view('stock.index', compact(
        'products',
        'movements',
        'totalProducts',
        'totalStock',
        'lowStockProducts',
        'outOfStockProducts',
        'totalMovements'
    ));
}

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
            'unit_cost' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {

            $product = Product::whereKey($request->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->type === 'out' &&
                $product->stock_quantity < $request->quantity) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Insufficient stock available.',
                ]);
            }

            if ($request->type === 'in') {
                $product->stock_quantity += $request->quantity;
            } else {
                $product->stock_quantity -= $request->quantity;
            }

            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'reason' => $request->reason,
                'unit_cost' => $request->unit_cost,
            ]);
        });

        return redirect()->route('stock.index')
            ->with('success', 'Stock movement recorded successfully.');
    }
}
