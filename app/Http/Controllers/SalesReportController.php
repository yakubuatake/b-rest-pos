<?php
namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();

        $startOfWeek = now()->startOfWeek()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();

        // Today's sales - exclude cancelled transactions
        $todayRevenue = Sale::whereNull('cancelled_at')
            ->whereDate('created_at', $today)
            ->sum('total_amount');

        $todayTransactions = Sale::whereNull('cancelled_at')
            ->whereDate('created_at', $today)
            ->count();

        // This week's sales
        $weekRevenue = Sale::whereNull('cancelled_at')
            ->whereDate('created_at', '>=', $startOfWeek)
            ->sum('total_amount');

        // This month's sales
        $monthRevenue = Sale::whereNull('cancelled_at')
            ->whereDate('created_at', '>=', $startOfMonth)
            ->sum('total_amount');

        // All-time sales
        $totalRevenue = Sale::whereNull('cancelled_at')
            ->sum('total_amount');

        $totalTransactions = Sale::whereNull('cancelled_at')
            ->count();

        // Payment method breakdown - exclude cancelled transactions
        $paymentBreakdown = Sale::whereNull('cancelled_at')
            ->select(
                'payment_method',
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        // Sales records - keep cancelled transactions visible
        $sales = Sale::with('customer', 'items')
            ->when($request->date, function ($query, $date) {
                $query->whereDate('created_at', $date);
            })
            ->latest()
            ->get();

        // Monthly profit - exclude cancelled sales
        $profitData = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereNull('sales.cancelled_at')
            ->where('sale_items.cost_price', '>', 0)
            ->whereDate('sales.created_at', '>=', $startOfMonth)
            ->selectRaw('
                SUM(sale_items.subtotal) as revenue,
                SUM(sale_items.cost_price * sale_items.quantity) as cost,
                SUM(sale_items.subtotal - (sale_items.cost_price * sale_items.quantity)) as profit
            ')
            ->first();

        $monthProfit = $profitData->profit ?? 0;

        return view('reports.index', compact(
            'todayRevenue',
            'todayTransactions',
            'weekRevenue',
            'monthRevenue',
            'totalRevenue',
            'totalTransactions',
            'paymentBreakdown',
            'sales',
            'monthProfit'
        ));
    }
}