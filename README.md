# Website Toko Kue SAMUHARNIA
PHP + MySQL + HTML + CSS + Bootstrap 5.

## Cara menjalankan (Windows/Mac/Linux dengan XAMPP)
1. Pasang XAMPP, lalu nyalakan **Apache** dan **MySQL**.
2. Salin folder `samuharnia` ke `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih file `database/samuharnia.sql`, klik **Import**.
4. Buka VS Code, pilih **File > Open Folder** dan buka folder `samuharnia` (mengedit kode).
5. Buka toko: `http://localhost/samuharnia/`
6. Panel penjual: `http://localhost/samuharnia/admin/login.php`
   Login awal: **admin / admin123** (segera ganti di menu Pengaturan).
7. Di menu Pengaturan, isi nomor WhatsApp dan rekening pembayaran yang asli.

Jika password MySQL Anda bukan kosong, ubah `config.php`.

## Alur pembeli
Menu > Keranjang > Data Pemesan > Pembayaran (upload bukti) > Sukses > Lanjut ke WhatsApp.

## Alur penjual
Login > lihat pesanan dan bukti bayar > ubah status > kelola produk dan pengaturan.

## Struktur
- `database/samuharnia.sql` : skema + data awal (admins, products, orders, order_items, settings)
- `config.php` : koneksi database dan fungsi bantu
- `index.php, menu.php, cart.php, checkout.php, payment.php, success.php` : halaman pembeli
- `admin/` : halaman penjual
- `uploads/` : bukti bayar dan foto produk
- `assets/` : CSS dan logo

## Catatan
Untuk dipakai online, gunakan hosting PHP + MySQL, pakai HTTPS, dan ganti password admin.
