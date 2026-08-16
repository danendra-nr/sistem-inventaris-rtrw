<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = \App\Models\Item::sum('total_stock');
        $availableItems = \App\Models\Item::sum('available_stock');
        $borrowedItemsCount = \App\Models\Borrowing::where('status', 'approved')->sum('quantity');
        
        $totalDamaged = \App\Models\Item::sum('condition_damaged_light') + \App\Models\Item::sum('condition_damaged_heavy');
        
        $pendingBorrowings = \App\Models\Borrowing::where('status', 'pending')->count();
        
        $recentBorrowings = \App\Models\Borrowing::with('item')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $itemsLimitStock = \App\Models\Item::where('available_stock', '<=', 2)
            ->orderBy('available_stock', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'availableItems',
            'borrowedItemsCount',
            'totalDamaged',
            'pendingBorrowings',
            'recentBorrowings',
            'itemsLimitStock'
        ));
    }
}
