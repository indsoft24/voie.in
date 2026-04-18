<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomerReportController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')->withCount(['orders', 'cartItems']);
        
        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Date range filter
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        $customers = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Calculate statistics for each customer
        foreach ($customers as $customer) {
            $customerOrders = Order::where('user_id', $customer->id);
            
            if ($dateFrom) {
                $customerOrders->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo) {
                $customerOrders->whereDate('created_at', '<=', $dateTo);
            }
            
            $customer->total_spent = $customerOrders->sum('total');
            $customer->order_count = $customerOrders->count();
            $customer->last_order_date = $customerOrders->latest('created_at')->value('created_at');
        }
        
        // Overall statistics
        $totalCustomers = User::where('role', 'customer')->count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        
        // Monthly statistics
        $monthlyStats = Order::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('COUNT(*) as order_count'),
            DB::raw('SUM(total) as revenue'),
            DB::raw('COUNT(DISTINCT user_id) as unique_customers')
        )
        ->where('status', '!=', 'cancelled')
        ->groupBy('month')
        ->orderBy('month', 'desc')
        ->limit(12)
        ->get();
        
        // Top customers
        $topCustomers = User::where('role', 'customer')
            ->get()
            ->map(function($user) {
                $user->orders_sum_total = Order::where('user_id', $user->id)
                    ->where('status', '!=', 'cancelled')
                    ->sum('total');
                $user->orders_count = Order::where('user_id', $user->id)
                    ->where('status', '!=', 'cancelled')
                    ->count();
                return $user;
            })
            ->sortByDesc('orders_sum_total')
            ->take(10)
            ->values();
        
        // Order status distribution
        $orderStatusDistribution = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();
        
        return view('admin.customers.reports', compact(
            'customers',
            'totalCustomers',
            'totalOrders',
            'totalRevenue',
            'averageOrderValue',
            'monthlyStats',
            'topCustomers',
            'orderStatusDistribution',
            'dateFrom',
            'dateTo'
        ));
    }
    
    public function show($id)
    {
        $customer = User::where('role', 'customer')->with(['orders.orderItems.product'])->findOrFail($id);
        
        $orders = $customer->orders()->with('orderItems.product')->orderBy('created_at', 'desc')->paginate(10);
        
        $totalSpent = $customer->orders()->where('status', '!=', 'cancelled')->sum('total');
        $totalOrders = $customer->orders()->count();
        $averageOrderValue = $totalOrders > 0 ? $totalSpent / $totalOrders : 0;
        
        // Order history chart data
        $orderHistory = $customer->orders()
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();
        
        return view('admin.customers.show', compact(
            'customer',
            'orders',
            'totalSpent',
            'totalOrders',
            'averageOrderValue',
            'orderHistory'
        ));
    }
}

