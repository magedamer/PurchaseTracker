<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalUsers = User::count();
        $totalAdmins = User::role('admin')->count();
        $totalRegularUsers = User::role('user')->count();
        $totalPurchases = Purchase::count();
        $totalSpent = Purchase::sum('total_amount');
        
        // Monthly spending trend
        $monthlySpending = Purchase::select(
            DB::raw('MONTH(purchase_date) as month'),
            DB::raw('YEAR(purchase_date) as year'),
            DB::raw('SUM(total_amount) as total')
        )
        ->groupBy('year', 'month')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->limit(6)
        ->get();
        
        // Top spending users
        $topUsers = Purchase::select('user_id', DB::raw('SUM(total_amount) as total'))
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
        
        // Category distribution
        $categoryStats = Purchase::select('category_id', DB::raw('SUM(total_amount) as total'))
            ->with('category')
            ->groupBy('category_id')
            ->get();
        
        // Recent purchases
        $recentPurchases = Purchase::with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalUsers', 'totalAdmins', 'totalRegularUsers',
            'totalPurchases', 'totalSpent', 'monthlySpending',
            'topUsers', 'categoryStats', 'recentPurchases'
        ));
    }
}