<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderMedicine;
use App\Models\OrderTransaction;
use App\Models\Medicine;
use App\Models\SupportTicket;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::get();
        // Calculate totals
        $data = [
            'sub_total' => $orders->sum('sub_total'),
            'discount' => $orders->sum('discount'),
            'total' => $orders->sum('total'),
            'paid' => $orders->sum('amount_paid'),
            'due' => $orders->sum('amount_due'),
            'total_customer' => Customer::count(),
            'total_order' => $orders->count(),
            'total_product' => Medicine::count(),
            'total_sale_item' => OrderMedicine::sum('quantity'),
        ];


        $startDate = Carbon::now()->subDays(30)->format('Y-m-d');
        $endDate = Carbon::now()->format('Y-m-d');
        if($request->has('daterange')) {
            $dates = explode(' to ', $request->query('daterange'));

            if (count($dates) == 2) {
                $startDate = Carbon::parse($dates[0])->format('Y-m-d');
                $endDate = Carbon::parse($dates[1])->format('Y-m-d');
            }
        }
        $dailyTotals = OrderTransaction::selectRaw('DATE(created_at) as date, SUM(amount) as total_amount')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy('date')
        ->orderBy('date', 'DESC')
        ->get();
        $dates = $dailyTotals->pluck('date')->toArray();
        $totalAmounts = $dailyTotals->pluck('total_amount')->toArray();
        $data['dates'] = $dates;
        $data['totalAmounts'] = $totalAmounts;
        $data['dateRange'] = 'from '. $startDate . ' to ' . $endDate;


        $currentYear = now()->year;
        $data['currentYear'] = $currentYear;

        $salesData = OrderTransaction::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount) as total_amount')
        ->whereYear('created_at', $currentYear)
        ->groupBy('month')
        ->orderBy('month', 'ASC')->pluck('total_amount', 'month')->toArray();
        $tempMonths = [];
        $tempTotalAmountMonth = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthKey = Carbon::create($currentYear, $i, 1)->format('Y-m');
            $tempMonths[] = $monthKey;
            $tempTotalAmountMonth[] = $salesData[$monthKey] ?? 0;
        }

        $data['months'] = $tempMonths;
        $data['totalAmountMonth'] = $tempTotalAmountMonth;

        // Recent Activity Feed - Last 5 orders
        $data['recentOrders'] = Order::with('customer')
            ->latest()
            ->limit(5)
            ->get();

        // Top Performing Stores - Customers ranked by sales
        $data['topStores'] = Customer::selectRaw('customers.id, customers.name, 
                                                   COUNT(orders.id) as transaction_count,
                                                   SUM(orders.total) as total_sales')
            ->leftJoin('orders', 'customers.id', '=', 'orders.customer_id')
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('total_sales')
            ->limit(10)
            ->get();

        // Return Items - Customer Returns
        $data['customerReturns'] = OrderMedicine::with(['medicine', 'order.customer'])
            ->where('return_quantity', '>', 0)
            ->latest()
            ->limit(5)
            ->get();

        // Return Items - Supplier Returns  
        $data['supplierReturns'] = \App\Models\PurchaseItem::with(['product', 'purchase.supplier'])
            ->where('return_quantity', '>', 0)
            ->latest()
            ->limit(5)
            ->get();

        return view('backend.index', $data);
    }

    public function profile()
    {
        $user = auth()->user();
        return view('backend.profile.index', compact('user'));
    }
}
