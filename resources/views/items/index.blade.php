@extends('layouts.app')

@section('title', 'Daftar Barang Inventaris')
@section('page_title', 'Daftar Barang Inventaris')

@section('content')
<div class="space-y-6">

    <!-- Header Actions and Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        
        <!-- Search and Category Filters -->
        <form action="{{ route('items.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode barang..."
                    class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                <div class="absolute left-3 top-2.5 text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="sm:w-48">
                <select name="category" onchange="this.form.submit()"
                    class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            @if(request('search') || request('category'))
                <a href="{{ route('items.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl text-center shrink-0 flex items-center justify-center">
                    Reset Filter
                </a>
            @endif
        </form>

        <!-- Add Button -->
        <a href="{{ route('items.create') }}" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl text-center transition shrink-0 flex items-center justify-center gap-2 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Barang
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100">
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Kode & Nama</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Total Stok</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Stok Tersedia</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Kondisi (B / R.L / R.B)</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Penyimpanan</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="py-4 px-6">
                            <p class="font-bold text-slate-900 text-sm">{{ $item->name }}</p>
                            <span class="text-xs text-slate-400 font-medium font-mono">{{ $item->code }}</span>
                        </td>
                        <td class="py-4 px-6 text-slate-600 text-sm font-semibold">
                            {{ $item->category }}
                        </td>
                        <td class="py-4 px-6 text-slate-800 text-sm font-bold">
                            {{ $item->total_stock }}
                        </td>
                        <td class="py-4 px-6">
                            @if($item->available_stock == 0)
                                <span class="px-2.5 py-1 text-[10px] font-bold bg-rose-50 text-rose-700 rounded-full border border-rose-200">Kosong / Habis</span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200">{{ $item->available_stock }} unit</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-1.5 text-xs font-semibold">
                                <span class="text-emerald-600" title="Baik">{{ $item->condition_good }}</span>
                                <span class="text-slate-300">/</span>
                                <span class="text-amber-600" title="Rusak Ringan">{{ $item->condition_damaged_light }}</span>
                                <span class="text-slate-300">/</span>
                                <span class="text-rose-600" title="Rusak Berat">{{ $item->condition_damaged_heavy }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-slate-500 text-sm font-medium">
                            {{ $item->storage_location }}
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('items.edit', $item->id) }}" class="p-2 text-slate-400 hover:text-brand-600 hover:bg-slate-100 rounded-lg transition" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus barang inventaris ini?')" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-sm font-medium">
                            Tidak ditemukan barang inventaris dalam database.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $items->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
