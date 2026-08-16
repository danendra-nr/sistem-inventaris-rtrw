<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $query = \App\Models\Item::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        $items = $query->orderBy('name')->paginate(10)->withQueryString();
        
        $categories = \App\Models\Item::select('category')->distinct()->pluck('category');

        return view('items.index', compact('items', 'categories'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:items,code',
            'category' => 'required|string|max:255',
            'condition_good' => 'required|integer|min:0',
            'condition_damaged_light' => 'required|integer|min:0',
            'condition_damaged_heavy' => 'required|integer|min:0',
            'storage_location' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $total_stock = $validated['condition_good'] + $validated['condition_damaged_light'] + $validated['condition_damaged_heavy'];
        
        $item = new \App\Models\Item($validated);
        $item->total_stock = $total_stock;
        $item->available_stock = $total_stock; // Initially, no borrowings
        $item->save();

        return redirect()->route('items.index')->with('success', 'Barang inventaris berhasil ditambahkan.');
    }

    public function edit(\App\Models\Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, \App\Models\Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:items,code,' . $item->id,
            'category' => 'required|string|max:255',
            'condition_good' => 'required|integer|min:0',
            'condition_damaged_light' => 'required|integer|min:0',
            'condition_damaged_heavy' => 'required|integer|min:0',
            'storage_location' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $total_stock = $validated['condition_good'] + $validated['condition_damaged_light'] + $validated['condition_damaged_heavy'];
        
        // Calculate borrowed quantity
        $borrowed_quantity = \App\Models\Borrowing::where('item_id', $item->id)
            ->where('status', 'approved')
            ->sum('quantity');

        $available_stock = $total_stock - $borrowed_quantity;

        if ($available_stock < 0) {
            return back()->withErrors([
                'total_stock' => 'Stok total baru tidak mencukupi karena jumlah barang yang sedang dipinjam aktif adalah ' . $borrowed_quantity . '.'
            ])->withInput();
        }

        $item->fill($validated);
        $item->total_stock = $total_stock;
        $item->available_stock = $available_stock;
        $item->save();

        return redirect()->route('items.index')->with('success', 'Barang inventaris berhasil diperbarui.');
    }

    public function destroy(\App\Models\Item $item)
    {
        // Check if there are active borrowings (pending or approved)
        $hasActiveBorrowings = \App\Models\Borrowing::where('item_id', $item->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($hasActiveBorrowings) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih ada transaksi peminjaman aktif/tertunda.');
        }

        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang inventaris berhasil dihapus.');
    }
}
