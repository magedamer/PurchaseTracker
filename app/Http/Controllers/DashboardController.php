<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        }
        
        return $this->userDashboard();
    }
    
    private function adminDashboard()
    {
        // Get all users
        $totalUsers = User::count();
        $totalAdmins = User::role('admin')->count();
        $totalRegularUsers = User::role('user')->count();
        $totalPurchases = Purchase::count();
        $totalSpent = Purchase::sum('total_amount');
        
        // Get recent purchases
        $recentPurchases = Purchase::with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Get top spending users
        $topUsers = Purchase::select('user_id', DB::raw('SUM(total_amount) as total'))
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
        
        // Get category statistics
        $categoryStats = Purchase::select('category_id', DB::raw('SUM(total_amount) as total'))
            ->with('category')
            ->groupBy('category_id')
            ->get();
        
        // Get monthly spending trend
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
        
        return view('admin.dashboard', compact(
            'totalUsers', 
            'totalAdmins', 
            'totalRegularUsers',
            'totalPurchases', 
            'totalSpent', 
            'recentPurchases',
            'topUsers',
            'categoryStats',
            'monthlySpending'
        ));
    }
    
    private function userDashboard()
    {
        $userId = Auth::id();
        $currentMonth = now()->month;
        $currentYear = now()->year;
        
        // Calculate totals
        $totalSpent = Purchase::where('user_id', $userId)->sum('total_amount');
        
        $monthlyTotal = Purchase::where('user_id', $userId)
            ->whereMonth('purchase_date', $currentMonth)
            ->whereYear('purchase_date', $currentYear)
            ->sum('total_amount');
        
        $totalItems = Purchase::where('user_id', $userId)
            ->whereMonth('purchase_date', $currentMonth)
            ->whereYear('purchase_date', $currentYear)
            ->sum('quantity');
        
        // Get recent purchases
        $recentPurchases = Purchase::with('category')
            ->where('user_id', $userId)
            ->orderBy('purchase_date', 'desc')
            ->limit(5)
            ->get();
        
        // Category spending for chart
        $categorySpending = Purchase::select('category_id', DB::raw('SUM(total_amount) as total'))
            ->where('user_id', $userId)
            ->whereMonth('purchase_date', $currentMonth)
            ->whereYear('purchase_date', $currentYear)
            ->groupBy('category_id')
            ->with('category')
            ->get();
        
        $categoryLabels = $categorySpending->map(fn($item) => $item->category->name ?? 'Unknown')->toArray();
        $categoryData = $categorySpending->map(fn($item) => (float) $item->total)->toArray();
        
        // If no data, show default message
        if (empty($categoryLabels)) {
            $categoryLabels = ['No purchases yet'];
            $categoryData = [0];
        }
        
        // Daily spending for current month
        $daysInMonth = now()->daysInMonth;
        $dailyData = [];
        $dailyLabels = [];
        
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dailyLabels[] = $i;
            $dailyTotal = Purchase::where('user_id', $userId)
                ->whereMonth('purchase_date', $currentMonth)
                ->whereYear('purchase_date', $currentYear)
                ->whereDay('purchase_date', $i)
                ->sum('total_amount');
            $dailyData[] = (float) $dailyTotal;
        }
        
        return view('dashboard', compact(
            'totalSpent',
            'monthlyTotal',
            'totalItems',
            'recentPurchases',
            'categoryLabels',
            'categoryData',
            'dailyData',
            'dailyLabels'
        ));
    }
}