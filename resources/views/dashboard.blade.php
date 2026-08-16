@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Inventaris')

@section('content')
<div class="space-y-8">

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Unit Barang</span>
                <span class="text-3xl font-bold text-slate-900">{{ $totalItems }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Tersedia di Gudang</span>
                <span class="text-3xl font-bold text-slate-900 text-emerald-600">{{ $availableItems }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Sedang Dipinjam</span>
                <span class="text-3xl font-bold text-slate-900 text-brand-600">{{ $borrowedItemsCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Barang Rusak</span>
                <span class="text-3xl font-bold text-slate-900 text-amber-600">{{ $totalDamaged }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left 2 Cols: Borrowing Requests / Activities -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Pending Borrowings Section -->
            @if($pendingBorrowings > 0)
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-slate-900">Persetujuan Peminjaman Baru</h3>
                    <span class="px-2.5 py-1 text-xs font-semibold bg-brand-50 text-brand-600 rounded-full">{{ $pendingBorrowings }} Menunggu</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($recentBorrowings->where('status', 'pending') as $borrowing)
                    <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-950">{{ $borrowing->borrower_name }}</span>
                                <span class="text-xs text-slate-400">({{ $borrowing->borrower_rt_rw }})</span>
                            </div>
                            <p class="text-sm text-slate-600">
                                Meminjam <span class="font-medium text-slate-950">{{ $borrowing->quantity }} unit</span> 
                                <span class="underline text-brand-600">{{ $borrowing->item->name }}</span>
                            </p>
                            <p class="text-xs text-slate-400">
                                Tanggal: {{ \Carbon\Carbon::parse($borrowing->borrow_date)->translatedFormat('d M') }} s/d {{ \Carbon\Carbon::parse($borrowing->return_date_plan)->translatedFormat('d M Y') }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <form action="{{ route('borrowings.reject', $borrowing->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" onclick="return confirm('Tolak permohonan peminjaman ini?')" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl transition">
                                    Tolak
                                </button>
                            </form>
                            <form action="{{ route('borrowings.approve', $borrowing->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl transition">
                                    Setujui
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Recent Activity List -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-slate-900">Aktivitas Peminjaman Terbaru</h3>
                    <a href="{{ route('borrowings.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700 transition">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100">
                                <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Peminjam</th>
                                <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Barang</th>
                                <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Jumlah</th>
                                <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentBorrowings as $b)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6">
                                    <p class="font-semibold text-slate-900 text-sm leading-none">{{ $b->borrower_name }}</p>
                                    <span class="text-[10px] text-slate-400 font-medium">{{ $b->borrower_rt_rw }}</span>
                                </td>
                                <td class="py-4 px-6 text-slate-700 text-sm font-medium">
                                    {{ $b->item->name }}
                                </td>
                                <td class="py-4 px-6 text-slate-800 text-sm font-bold">
                                    {{ $b->quantity }}
                                </td>
                                <td class="py-4 px-6">
                                    @if($b->status === 'pending')
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-amber-50 text-amber-700 rounded-full border border-amber-200">Menunggu</span>
                                    @elseif($b->status === 'approved')
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-blue-50 text-blue-700 rounded-full border border-blue-200">Dipinjam</span>
                                    @elseif($b->status === 'returned')
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200">Kembali</span>
                                    @else
                                        <span class="px-2.5 py-1 text-[10px] font-bold bg-rose-50 text-rose-700 rounded-full border border-rose-200">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-slate-400 font-medium">Belum ada aktivitas transaksi peminjaman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Right 1 Col: Alert / Stock Limit -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-slate-900 mb-4 text-sm">Pintasan Cepat</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('items.create') }}" class="flex flex-col items-center justify-center p-4 rounded-xl border border-slate-100 hover:border-brand-200 hover:bg-brand-50/30 text-center transition group">
                        <div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-800">Tambah Barang</span>
                    </a>
                    
                    <a href="{{ route('borrowings.create') }}" class="flex flex-col items-center justify-center p-4 rounded-xl border border-slate-100 hover:border-brand-200 hover:bg-brand-50/30 text-center transition group">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-800">Buat Pinjaman</span>
                    </a>
                </div>
            </div>

            <!-- Low Stock Warnings -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-slate-900 mb-4 text-sm">Pemberitahuan Stok Menipis</h3>
                <div class="space-y-4">
                    @forelse($itemsLimitStock as $item)
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-800 truncate">{{ $item->name }}</p>
                            <span class="text-xs text-slate-400 font-medium">{{ $item->code }}</span>
                        </div>
                        <span class="px-2 py-0.5 text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded-lg shrink-0">
                            Stok: {{ $item->available_stock }}
                        </span>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 font-medium text-center py-4">Semua stok barang tercukupi dan aman.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
