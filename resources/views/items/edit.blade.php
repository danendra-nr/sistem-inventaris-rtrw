@extends('layouts.app')

@section('title', 'Ubah Barang')
@section('page_title', 'Ubah Barang')

@section('content')
<div class="max-w-3xl bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-slate-900 text-lg">Ubah Barang: {{ $item->name }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">Edit detail informasi barang inventaris.</p>
        </div>
        <a href="{{ route('items.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 border border-slate-200 rounded-xl transition">
            Kembali
        </a>
    </div>

    <!-- Error Custom from total_stock change validation -->
    @error('total_stock')
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center gap-3 text-sm">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>{{ $message }}</div>
        </div>
    @enderror

    <form action="{{ route('items.update', $item->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Nama Barang -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Barang *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('name')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kode Barang -->
            <div>
                <label for="code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kode Barang (Unique) *</label>
                <input type="text" name="code" id="code" value="{{ old('code', $item->code) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('code')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="category" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kategori Barang *</label>
                <input type="text" name="category" id="category" value="{{ old('category', $item->category) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('category')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Lokasi Penyimpanan -->
            <div>
                <label for="storage_location" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Lokasi Penyimpanan *</label>
                <input type="text" name="storage_location" id="storage_location" value="{{ old('storage_location', $item->storage_location) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('storage_location')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <hr class="border-slate-100 my-6">

        <h4 class="font-bold text-slate-900 text-sm mb-3">Kondisi & Jumlah Stok (Akan otomatis menjumlahkan Stok Total)</h4>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <!-- Baik -->
            <div>
                <label for="condition_good" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kondisi Baik *</label>
                <input type="number" name="condition_good" id="condition_good" value="{{ old('condition_good', $item->condition_good) }}" min="0" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('condition_good')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Rusak Ringan -->
            <div>
                <label for="condition_damaged_light" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Rusak Ringan *</label>
                <input type="number" name="condition_damaged_light" id="condition_damaged_light" value="{{ old('condition_damaged_light', $item->condition_damaged_light) }}" min="0" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('condition_damaged_light')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Rusak Berat -->
            <div>
                <label for="condition_damaged_heavy" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Rusak Berat *</label>
                <input type="number" name="condition_damaged_heavy" id="condition_damaged_heavy" value="{{ old('condition_damaged_heavy', $item->condition_damaged_heavy) }}" min="0" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('condition_damaged_heavy')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Keterangan / Catatan -->
        <div>
            <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Keterangan / Catatan (Optional)</label>
            <textarea name="notes" id="notes" rows="4"
                class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">{{ old('notes', $item->notes) }}</textarea>
            @error('notes')
                <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <button type="submit" class="px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                Perbarui Barang
            </button>
        </div>
    </form>
</div>
@endsection
