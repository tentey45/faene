<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Food;
use App\Models\Booking;
use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalFoods = Food::count();
        $totalBookings = Booking::count();
        $totalOrders = Order::count();

        // Let's also fetch some recent bookings and orders for convenience
        $recentBookings = Booking::with('user')->latest()->take(5)->get();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalFoods',
            'totalBookings',
            'totalOrders',
            'recentBookings',
            'recentOrders'
        ));
    }
}
