<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            // --- Base query for admin (sees all purchases) ---
            $query = Purchase::with(['user', 'category']);

            // Filter by specific user
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            // Filter by month
            if ($request->filled('month')) {
                $query->whereMonth('purchase_date', $request->month);
            }

            // Filter by year
            if ($request->filled('year')) {
                $query->whereYear('purchase_date', $request->year);
            }

            // Filter by category
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            $purchases   = $query->orderBy('purchase_date', 'desc')->paginate(15);

            // Stats respect the same filters
            $statsQuery = Purchase::query();
            if ($request->filled('user_id'))  $statsQuery->where('user_id', $request->user_id);
            if ($request->filled('month'))    $statsQuery->whereMonth('purchase_date', $request->month);
            if ($request->filled('year'))     $statsQuery->whereYear('purchase_date', $request->year);
            if ($request->filled('category')) $statsQuery->where('category_id', $request->category);

            $totalSpent   = (clone $statsQuery)->sum('total_amount');
            $monthlyTotal = Purchase::whereMonth('purchase_date', now()->month)
                                    ->whereYear('purchase_date', now()->year)
                                    ->sum('total_amount');

            $users = \App\Models\User::orderBy('name')->get();

        } else {
            // --- Base query for regular user (sees only their own purchases) ---
            $query = Purchase::with('category')->where('user_id', $user->id);

            // Filter by month
            if ($request->filled('month')) {
                $query->whereMonth('purchase_date', $request->month);
            }

            // Filter by year
            if ($request->filled('year')) {
                $query->whereYear('purchase_date', $request->year);
            }

            // Filter by category
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            $purchases = $query->orderBy('purchase_date', 'desc')->paginate(15);

            // Stats respect the same filters
            $statsQuery = Purchase::where('user_id', $user->id);
            if ($request->filled('month'))    $statsQuery->whereMonth('purchase_date', $request->month);
            if ($request->filled('year'))     $statsQuery->whereYear('purchase_date', $request->year);
            if ($request->filled('category')) $statsQuery->where('category_id', $request->category);

            $totalSpent   = (clone $statsQuery)->sum('total_amount');
            $monthlyTotal = Purchase::where('user_id', $user->id)
                                    ->whereMonth('purchase_date', now()->month)
                                    ->whereYear('purchase_date', now()->year)
                                    ->sum('total_amount');

            $users = collect();
        }

        $categories = Category::orderBy('name')->get();

        return view('purchases.index', compact(
            'purchases',
            'categories',
            'totalSpent',
            'monthlyTotal',
            'users'
        ));
    }

    public function create()
    {
        // Only regular users can add purchases
        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('purchases.index')
                ->with('error', 'Admin cannot add purchases. Only regular users can add purchases.');
        }

        $categories = Category::orderBy('name')->get();
        return view('purchases.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Only regular users can add purchases
        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('purchases.index')
                ->with('error', 'Admin cannot add purchases.');
        }

        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'item_name'     => 'required|string|max:255',
            'description'   => 'nullable|string',
            'amount'        => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:1',
            'purchase_date' => 'required|date',
            'payment_method'=> 'required|string',
            'store_name'    => 'nullable|string|max:255',
            'receipt_image' => 'nullable|image|max:2048',
        ]);

        $purchase = new Purchase();
        $purchase->user_id       = Auth::id();
        $purchase->category_id   = $request->category_id;
        $purchase->item_name     = $request->item_name;
        $purchase->description   = $request->description;
        $purchase->amount        = $request->amount;
        $purchase->quantity      = $request->quantity;
        $purchase->total_amount  = $request->amount * $request->quantity;
        $purchase->purchase_date = $request->purchase_date;
        $purchase->payment_method = $request->payment_method;
        $purchase->store_name    = $request->store_name;

        if ($request->hasFile('receipt_image')) {
            $purchase->receipt_image = $request->file('receipt_image')->store('receipts', 'public');
        }

        $purchase->save();

        return redirect()->route('purchases.index')
            ->with('success', __('Purchase added successfully!'));
    }

    public function edit($id)
    {
        $purchase = Purchase::findOrFail($id);

        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('purchases.index')
                ->with('error', 'Admin cannot edit purchases.');
        }

        if ($purchase->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $categories = Category::orderBy('name')->get();
        return view('purchases.edit', compact('purchase', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('purchases.index')
                ->with('error', 'Admin cannot update purchases.');
        }

        if ($purchase->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'item_name'     => 'required|string|max:255',
            'description'   => 'nullable|string',
            'amount'        => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:1',
            'purchase_date' => 'required|date',
            'payment_method'=> 'required|string',
            'store_name'    => 'nullable|string|max:255',
            'receipt_image' => 'nullable|image|max:2048',
        ]);

        $purchase->category_id    = $request->category_id;
        $purchase->item_name      = $request->item_name;
        $purchase->description    = $request->description;
        $purchase->amount         = $request->amount;
        $purchase->quantity       = $request->quantity;
        $purchase->total_amount   = $request->amount * $request->quantity;
        $purchase->purchase_date  = $request->purchase_date;
        $purchase->payment_method = $request->payment_method;
        $purchase->store_name     = $request->store_name;

        if ($request->hasFile('receipt_image')) {
            if ($purchase->receipt_image) {
                Storage::disk('public')->delete($purchase->receipt_image);
            }
            $purchase->receipt_image = $request->file('receipt_image')->store('receipts', 'public');
        }

        $purchase->save();

        return redirect()->route('purchases.index')
            ->with('success', __('Purchase updated successfully!'));
    }

    public function destroy($id)
    {
        $purchase = Purchase::findOrFail($id);

        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('purchases.index')
                ->with('error', 'Admin cannot delete purchases.');
        }

        if ($purchase->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if ($purchase->receipt_image) {
            Storage::disk('public')->delete($purchase->receipt_image);
        }

        $purchase->delete();

        return redirect()->route('purchases.index')
            ->with('success', __('Purchase deleted successfully!'));
    }
}
