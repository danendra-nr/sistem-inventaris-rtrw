@extends('layouts.app')

@section('title', 'Tambah Barang Baru')
@section('page_title', 'Tambah Barang Baru')

@section('content')
<div class="max-w-3xl bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-slate-900 text-lg">Form Pendataan Barang</h3>
            <p class="text-xs text-slate-500 mt-0.5">Semua kolom berlabel bintang (*) wajib diisi.</p>
        </div>
        <a href="{{ route('items.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 border border-slate-200 rounded-xl transition">
            Kembali
        </a>
    </div>

    <form action="{{ route('items.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Nama Barang -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Barang *</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Tenda Hajatan, Kursi Lipat"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('name')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kode Barang -->
            <div>
                <label for="code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kode Barang (Unique) *</label>
                <input type="text" name="code" id="code" value="{{ old('code') }}" required placeholder="Contoh: INV-TND-001"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('code')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="category" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kategori Barang *</label>
                <input type="text" name="category" id="category" value="{{ old('category') }}" required placeholder="Contoh: Elektronik, Tenda & Kursi, dll"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('category')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Lokasi Penyimpanan -->
            <div>
                <label for="storage_location" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Lokasi Penyimpanan *</label>
                <input type="text" name="storage_location" id="storage_location" value="{{ old('storage_location') }}" required placeholder="Contoh: Gudang RT, Rumah RT, Pos Satpam"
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
                <input type="number" name="condition_good" id="condition_good" value="{{ old('condition_good', 0) }}" min="0" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('condition_good')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Rusak Ringan -->
            <div>
                <label for="condition_damaged_light" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Rusak Ringan *</label>
                <input type="number" name="condition_damaged_light" id="condition_damaged_light" value="{{ old('condition_damaged_light', 0) }}" min="0" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('condition_damaged_light')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Rusak Berat -->
            <div>
                <label for="condition_damaged_heavy" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Rusak Berat *</label>
                <input type="number" name="condition_damaged_heavy" id="condition_damaged_heavy" value="{{ old('condition_damaged_heavy', 0) }}" min="0" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('condition_damaged_heavy')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Keterangan / Catatan -->
        <div>
            <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Keterangan / Catatan (Optional)</label>
            <textarea name="notes" id="notes" rows="4" placeholder="Keterangan tambahan mengenai fisik barang atau detail penyimpanan..."
                class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">{{ old('notes') }}</textarea>
            @error('notes')
                <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <button type="submit" class="px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                Simpan Barang
            </button>
        </div>
    </form>
</div>
@endsection
