<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        // Inventory summary
        $totalProducts = Product::count();

        $inStock = Product::where('stock_quantity', '>', 5)->count();

        $lowStock = Product::whereBetween('stock_quantity', [1, 5])->count();

        $outOfStock = Product::where('stock_quantity', '<=', 0)->count();

        // Low stock and out-of-stock products
        $stockAlerts = Product::where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity', 'asc')
            ->get();

        return view('products.index', compact(
            'products',
            'totalProducts',
            'inStock',
            'lowStock',
            'outOfStock',
            'stockAlerts'
        ));
    }

    public function store(Request $request)
    {
        Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'stock_quantity' => $request->stock_quantity,
        ]);

        return redirect('/products');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update([
            'name' => $request->name,
            'category' => $request->category,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'stock_quantity' => $request->stock_quantity,
        ]);

        return redirect('/products');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect('/products')
            ->with('success', 'Product deleted successfully.');
    }
}