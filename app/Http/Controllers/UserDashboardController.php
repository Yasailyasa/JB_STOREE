<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;

class UserDashboardController extends Controller
{
    public function index()
    {
        // Calculate user stats
        $user = Auth::user();
        $myOrdersCount = $user->penjualanOrders()->count();
        $availableProductsCount = Produk::count();
        $totalSpent = $user->penjualanOrders()->where('status', 'delivered')->sum('total_harga');

        // Fetch purchase data for the authenticated user (for chart)
        $purchaseData = $user->penjualanOrders()
            ->selectRaw('DATE(tanggal_order) as date, SUM(total_harga) as total')
            ->where('status', 'delivered')
            ->groupBy('date')
            ->orderBy('date')
            ->take(7)
            ->get()
            ->pluck('total', 'date')
            ->toArray();

        return view('user.dashboard', compact(
            'myOrdersCount',
            'availableProductsCount',
            'totalSpent',
            'purchaseData'
        ));
    }
}
