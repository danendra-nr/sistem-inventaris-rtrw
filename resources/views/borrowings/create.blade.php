@extends('layouts.app')

@section('title', 'Catat Peminjaman Barang')
@section('page_title', 'Catat Peminjaman Barang')

@section('content')
<div class="max-w-3xl bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-slate-900 text-lg">Form Transaksi Peminjaman</h3>
            <p class="text-xs text-slate-500 mt-0.5">Catat warga yang meminjam barang inventaris warga.</p>
        </div>
        <a href="{{ route('borrowings.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 border border-slate-200 rounded-xl transition">
            Kembali
        </a>
    </div>

    <form action="{{ route('borrowings.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Nama Peminjam -->
            <div>
                <label for="borrower_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap Peminjam *</label>
                <input type="text" name="borrower_name" id="borrower_name" value="{{ old('borrower_name') }}" required placeholder="Nama Warga"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('borrower_name')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Nomor HP / WhatsApp -->
            <div>
                <label for="borrower_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor HP / WhatsApp *</label>
                <input type="text" name="borrower_phone" id="borrower_phone" value="{{ old('borrower_phone') }}" required placeholder="Contoh: 08123456789"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('borrower_phone')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- RT / RW -->
            <div>
                <label for="borrower_rt_rw" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Asal Wilayah (RT / RW) *</label>
                <input type="text" name="borrower_rt_rw" id="borrower_rt_rw" value="{{ old('borrower_rt_rw') }}" required placeholder="Contoh: RT 03 / RW 05"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('borrower_rt_rw')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Pilih Barang -->
            <div>
                <label for="item_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Barang Inventaris *</label>
                <select name="item_id" id="item_id" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition bg-white">
                    <option value="">-- Pilih Barang (Stok Tersedia) --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }} (Tersedia: {{ $item->available_stock }})
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jumlah Pinjam -->
            <div>
                <label for="quantity" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Jumlah Yang Dipinjam *</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('quantity')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Status Awal -->
            <div>
                <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Awal Transaksi *</label>
                <select name="status" id="status" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition bg-white">
                    <option value="approved" {{ old('status', 'approved') == 'approved' ? 'selected' : '' }}>Disetujui Langsung (Stok Berkurang)</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Menunggu Persetujuan (Stok Belum Berkurang)</option>
                </select>
                @error('status')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tanggal Pinjam -->
            <div>
                <label for="borrow_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tanggal Pinjam *</label>
                <input type="date" name="borrow_date" id="borrow_date" value="{{ old('borrow_date', date('Y-m-d')) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('borrow_date')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Rencana Tanggal Pengembalian -->
            <div>
                <label for="return_date_plan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Rencana Tanggal Kembali *</label>
                <input type="date" name="return_date_plan" id="return_date_plan" value="{{ old('return_date_plan', date('Y-m-d', strtotime('+3 days'))) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">
                @error('return_date_plan')
                    <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Keterangan -->
        <div>
            <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Keperluan Peminjaman / Keterangan Tambahan</label>
            <textarea name="notes" id="notes" rows="3" placeholder="Contoh: Digunakan untuk hajatan pernikahan warga..."
                class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition">{{ old('notes') }}</textarea>
            @error('notes')
                <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <button type="submit" class="px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                Catat Transaksi
            </button>
        </div>
    </form>
</div>
@endsection
