@extends('layouts.app')

@section('title', 'Transaksi Peminjaman')
@section('page_title', 'Transaksi Peminjaman')

@section('content')
<div class="space-y-6">

    <!-- Header Actions and Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        
        <!-- Search and Status Filters -->
        <form action="{{ route('borrowings.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama peminjam, RT/RW, atau barang..."
                    class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                <div class="absolute left-3 top-2.5 text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="sm:w-48">
                <select name="status" onchange="this.form.submit()"
                    class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition bg-white">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            @if(request('search') || request('status'))
                <a href="{{ route('borrowings.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl text-center shrink-0 flex items-center justify-center">
                    Reset Filter
                </a>
            @endif
        </form>

        <!-- Record Button -->
        <a href="{{ route('borrowings.create') }}" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl text-center transition shrink-0 flex items-center justify-center gap-2 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Catat Peminjaman
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100">
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Peminjam</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Hubungi</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Barang / Qty</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Rentang Waktu</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Tgl Kembali</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($borrowings as $b)
                    <tr class="hover:bg-slate-50/50 transition">
                        <!-- Borrower Info -->
                        <td class="py-4 px-6">
                            <p class="font-bold text-slate-900 text-sm">{{ $b->borrower_name }}</p>
                            <span class="text-xs text-slate-400 font-semibold">{{ $b->borrower_rt_rw }}</span>
                        </td>
                        <!-- Phone -->
                        <td class="py-4 px-6 text-slate-600 text-sm font-semibold">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $b->borrower_phone) }}" target="_blank" class="hover:text-emerald-600 flex items-center gap-1">
                                {{ $b->borrower_phone }}
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </a>
                        </td>
                        <!-- Item / Qty -->
                        <td class="py-4 px-6">
                            <p class="font-semibold text-slate-800 text-sm">{{ $b->item->name }}</p>
                            <span class="text-xs text-brand-600 font-bold">{{ $b->quantity }} unit</span>
                        </td>
                        <!-- Borrow & Plan Date -->
                        <td class="py-4 px-6 text-slate-600 text-xs font-medium">
                            <div>Pinjam: {{ \Carbon\Carbon::parse($b->borrow_date)->translatedFormat('d M Y') }}</div>
                            <div class="text-slate-400 mt-0.5">Rencana: {{ \Carbon\Carbon::parse($b->return_date_plan)->translatedFormat('d M Y') }}</div>
                        </td>
                        <!-- Returned Date -->
                        <td class="py-4 px-6 text-slate-600 text-sm font-medium">
                            @if($b->returned_date)
                                {{ \Carbon\Carbon::parse($b->returned_date)->translatedFormat('d M Y') }}
                            @else
                                <span class="text-slate-300">-</span>
                            @endif
                        </td>
                        <!-- Status Badge -->
                        <td class="py-4 px-6">
                            @if($b->status === 'pending')
                                <span class="px-2.5 py-1 text-[10px] font-bold bg-amber-50 text-amber-700 rounded-full border border-amber-200">Menunggu Persetujuan</span>
                            @elseif($b->status === 'approved')
                                <span class="px-2.5 py-1 text-[10px] font-bold bg-blue-50 text-blue-700 rounded-full border border-blue-200">Sedang Dipinjam</span>
                            @elseif($b->status === 'returned')
                                <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200">Sudah Kembali</span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-bold bg-rose-50 text-rose-700 rounded-full border border-rose-200">Ditolak / Dibatalkan</span>
                            @endif
                        </td>
                        <!-- Actions -->
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if($b->status === 'pending')
                                    <!-- Reject Form -->
                                    <form action="{{ route('borrowings.reject', $b->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Tolak permohonan ini?')" class="px-3 py-1.5 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">
                                            Tolak
                                        </button>
                                    </form>

                                    <!-- Approve Form -->
                                    <form action="{{ route('borrowings.approve', $b->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl transition">
                                            Setujui
                                        </button>
                                    </form>
                                @endif

                                @if($b->status === 'approved')
                                    <!-- Return Form -->
                                    <form action="{{ route('borrowings.return', $b->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Konfirmasi pengembalian barang ini?')" class="px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">
                                            Kembalikan
                                        </button>
                                    </form>
                                @endif

                                @if($b->status === 'returned' || $b->status === 'rejected')
                                    <span class="text-xs text-slate-400 font-semibold px-2 py-1">Selesai</span>
                                @endif

                                <!-- Delete / Rollback Form -->
                                <form action="{{ route('borrowings.destroy', $b->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus/Rollback transaksi peminjaman ini? Jika sedang aktif dipinjam, stok barang akan dikembalikan otomatis.')" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition" title="Hapus / Rollback">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-sm font-medium">
                            Tidak ditemukan data transaksi peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($borrowings->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $borrowings->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
