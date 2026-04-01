<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{User, Order, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalPaidOrders = Order::where('status', 'paid')->count();
        $totalPendingOrders = Order::where('status', 'pending')->count();
        $totalRevenue = Order::where('status', 'paid')->sum('total_amount');

        return response()->json([
            'status' => true,
            'message' => 'Admin dashboard summary',
            'data' => [
                'total_users' => $totalUsers,
                'total_products' => $totalProducts,
                'total_orders' => $totalOrders,
                'total_paid_orders' => $totalPaidOrders,
                'total_pending_orders' => $totalPendingOrders,
                'total_revenue' => $totalRevenue,
            ]
        ]);
    }
}
