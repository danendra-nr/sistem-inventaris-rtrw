<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $query = \App\Models\Borrowing::with('item');

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('borrower_name', 'like', "%{$search}%")
                  ->orWhere('borrower_rt_rw', 'like', "%{$search}%")
                  ->orWhereHas('item', function($itemQuery) use ($search) {
                      $itemQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $items = \App\Models\Item::where('available_stock', '>', 0)->orderBy('name')->get();
        return view('borrowings.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'borrower_phone' => 'required|string|max:20',
            'borrower_rt_rw' => 'required|string|max:100',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'borrow_date' => 'required|date',
            'return_date_plan' => 'required|date|after_or_equal:borrow_date',
            'status' => 'required|in:pending,approved',
            'notes' => 'nullable|string',
        ]);

        $item = \App\Models\Item::findOrFail($validated['item_id']);

        if ($validated['status'] === 'approved') {
            if ($validated['quantity'] > $item->available_stock) {
                return back()->withErrors([
                    'quantity' => 'Stok barang tidak mencukupi. Stok tersedia saat ini: ' . $item->available_stock
                ])->withInput();
            }
            // Update stock
            $item->decrement('available_stock', $validated['quantity']);
        }

        \App\Models\Borrowing::create($validated);

        return redirect()->route('borrowings.index')->with('success', 'Transaksi peminjaman berhasil dicatat.');
    }

    public function approve(\App\Models\Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Status transaksi tidak dapat disetujui.');
        }

        $item = $borrowing->item;

        if ($borrowing->quantity > $item->available_stock) {
            return back()->with('error', 'Stok barang tidak mencukupi untuk menyetujui peminjaman ini. Stok saat ini: ' . $item->available_stock);
        }

        // Decrement stock
        $item->decrement('available_stock', $borrowing->quantity);
        
        $borrowing->status = 'approved';
        $borrowing->save();

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject(\App\Models\Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Transaksi yang sudah diproses tidak bisa ditolak.');
        }

        $borrowing->status = 'rejected';
        $borrowing->save();

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function returnItem(\App\Models\Borrowing $borrowing)
    {
        if ($borrowing->status !== 'approved') {
            return back()->with('error', 'Hanya peminjaman dengan status Disetujui yang dapat dikembalikan.');
        }

        $item = $borrowing->item;
        
        // Return stock
        $item->increment('available_stock', $borrowing->quantity);

        $borrowing->status = 'returned';
        $borrowing->returned_date = now()->format('Y-m-d');
        $borrowing->save();

        return redirect()->route('borrowings.index')->with('success', 'Barang berhasil dikembalikan.');
    }

    public function destroy(\App\Models\Borrowing $borrowing)
    {
        // If the borrowing was approved (active), rollback the stock before deleting
        if ($borrowing->status === 'approved') {
            $item = $borrowing->item;
            $item->increment('available_stock', $borrowing->quantity);
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', 'Transaksi peminjaman berhasil dihapus / di-rollback.');
    }
}
