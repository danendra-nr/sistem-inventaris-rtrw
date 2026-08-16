# Sistem Inventaris RT/RW

Sistem Inventaris RT/RW adalah platform berbasis web khusus administrator (pengurus RT/RW) untuk mengelola pendataan aset barang lingkungan serta pencatatan transaksi peminjaman oleh warga secara teratur, efisien, dan otomatis.

![Tampilan Sistem](public/assets/img/sc1.webp)

---

## Fitur Utama

### Pengelolaan Barang Inventaris (Aset)
- Pendataan barang secara terperinci mencakup kode inventaris unik, kategori, lokasi gudang/tempat penyimpanan, dan catatan tambahan.
- Klasifikasi kondisi fisik barang yang terbagi menjadi Kondisi Baik, Rusak Ringan, dan Rusak Berat.
- Sinkronisasi otomatis sisa stok barang yang tersedia di gudang secara realtime berdasarkan jumlah barang yang sedang aktif dipinjam warga.

### Pengelolaan Transaksi Peminjaman dan Pengembalian
- Pencatatan peminjaman langsung oleh admin dengan informasi lengkap peminjam (Nama, RT/RW, nomor telepon/WhatsApp).
- Alur persetujuan peminjaman yang fleksibel (status Menunggu Persetujuan atau langsung Disetujui).
- Pengembalian barang sekali klik yang otomatis mengembalikan jumlah stok barang ke gudang penyimpanan.
- Pembatalan atau penolakan transaksi peminjaman (status Ditolak).
- Hapus dan Rollback Transaksi: Fitur untuk menghapus riwayat transaksi peminjaman yang sekaligus secara otomatis mengembalikan atau menyesuaikan kembali stok barang jika peminjaman yang dihapus sedang berstatus aktif dipinjam.

### Dashboard Ringkasan Eksekutif
- Statistik total aset, jumlah barang tersedia, barang sedang dipinjam, dan total barang rusak.
- Tampilan daftar tunggu persetujuan peminjaman warga dengan respon cepat (Setujui/Tolak).
- Log aktivitas peminjaman terbaru warga.
- Pemberitahuan otomatis (alert warning) jika ada stok barang inventaris tertentu yang menipis (stok kurang dari atau sama dengan 2).

---

## Stack Teknologi

- Backend: Laravel 13
- Database: MySQL (Eloquent ORM)
- PHP Version: PHP >= 8.3
- Frontend: Tailwind CSS v4 (via Vite), Google Fonts (Plus Jakarta Sans)
- Responsive Design: Sidebar interaktif yang otomatis menyesuaikan pada layar handphone/tablet dengan menu hamburger dan overlay.

---

## Panduan Instalasi dan Penggunaan

### 1. Klon dan Setup Environment
Pastikan Anda memiliki PHP (>= 8.3), Node.js, Composer, dan NPM terpasang di sistem.

```bash
# Klon repositori
git clone https://github.com/danendra-nr/sistem-inventaris-rtrw
cd sistem-inventaris-rtrw

# Pasang dependensi PHP
composer install

# Pasang dependensi Node.js
npm install

# Salin konfigurasi env
cp .env.example .env
```

Buka berkas `.env` yang baru disalin, cari bagian koneksi database dan sesuaikan nilainya:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sistem_inventaris_rtrw
DB_USERNAME=root
DB_PASSWORD=root
```

Setelah itu, buat application key:

```bash
# Generate Key aplikasi
php artisan key:generate
```

### 2. Migrasi dan Seeder Database
Menjalankan migrasi tabel items, borrowings, users sekaligus mengisi data pengujian awal (sampel barang dan riwayat peminjaman).

```bash
# Jalankan migrasi dan seeder
php artisan migrate --seed
# Atau jika ingin membersihkan database dari awal
php artisan migrate:fresh --seed
```

### 3. Kompilasi Aset Frontend (Vite)
Kompilasi aset stylesheet Tailwind v4 menggunakan Vite.

```bash
# Jalankan server pengembangan Vite (hot-reload)
npm run dev

# Atau kompilasi untuk produksi
npm run build
```

### 4. Menjalankan Server Lokal
```bash
php artisan serve
```
Aplikasi dapat diakses di http://127.0.0.1:8000/.

---

## Kredensial Akses Admin

Gunakan informasi berikut untuk masuk ke portal administrator:
- Email: admin@rtrw.local
- Password: password
