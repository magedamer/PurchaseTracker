<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function exportMonthly(Request $request, $month, $year)
    {
        $purchases = Purchase::with('category')
            ->where('user_id', Auth::id())
            ->whereMonth('purchase_date', $month)
            ->whereYear('purchase_date', $year)
            ->get();
        
        $totalAmount = $purchases->sum('total_amount');
        $categoryTotals = $purchases->groupBy('category.name')
            ->map(function ($items) {
                return $items->sum('total_amount');
            });
        
        $pdf = Pdf::loadView('reports.monthly', compact('purchases', 'totalAmount', 'categoryTotals', 'month', 'year'));
        
        return $pdf->download("monthly_report_{$month}_{$year}.pdf");
    }
}