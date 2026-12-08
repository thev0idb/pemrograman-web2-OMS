# OMS — Open Stock Management System (Laravel)

## Fitur
- Onboarding: registrasi perusahaan (nama, pemilik, jumlah karyawan, jenis barang)
- Pilihan database: built-in (SQLite/MySQL/PostgreSQL) atau provider eksternal (Supabase/Neon = PostgreSQL connection string; Firebase via REST API)
- Dashboard dengan grafik penjualan (Chart.js)
- Produk & stok masuk/keluar dengan validasi stok (stok tidak boleh minus)
- Karyawan: import CSV/XLSX, ubah username/password, status resign
- Penjualan: filter tanggal (dari-sampai), export Excel & PDF

## Instalasi
composer create-project laravel/laravel oms
cd oms
# salin semua file dari paket ini ke project
composer require maatwebsite/excel barryvdh/laravel-dompdf
php artisan migrate
php artisan serve
