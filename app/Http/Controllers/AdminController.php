<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User; // Assuming User model is available
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the Store Admin Dashboard.
     */
    public function dashboard()
    {
        // 1. Key Metrics
        $totalProducts = Product::count();
        $totalOrders = Order::count();

        // 2. Recent Activity (Last 5 orders)
        $recentOrders = Order::with('user')
                             ->orderBy('created_at', 'desc')
                             ->take(5)
                             ->get();
        
        // 3. Low Stock Items (Top 5)
        $lowStockProducts = Product::orderBy('stock')
                                   ->where('stock', '<', 10) // Define low stock threshold
                                   ->take(5)
                                   ->get();

        return view('admin.dashboard', compact(
            'totalProducts', 
            'totalOrders', 
            'recentOrders',
            'lowStockProducts'
        ));
    }
}