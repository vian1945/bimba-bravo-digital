# Integrasi Midtrans Snap Sandbox BIMBA BRAVO

## Kondisi proyek

Integrasi melanjutkan aplikasi yang tersedia. Versi terpasang adalah Laravel 12.70.0 dan PHP 8.3.33, dengan SQLite lokal. Tidak ada downgrade ke Laravel 11. SDK resmi `midtrans/midtrans-php` 2.6.2 dipasang melalui Composer. Sinkronisasi database teman ditunda sesuai arahan pengguna.

## Menjalankan integrasi

1. Jalankan `composer install`. Gunakan PHP Laragon 8.3 atau versi yang memenuhi `composer.lock`.
2. Siapkan `.env` lokal, pertahankan `APP_KEY` dan konfigurasi database yang sudah digunakan. Jangan menyalin `.env` ke GitHub.
3. Login ke [dashboard Midtrans Sandbox](https://dashboard.sandbox.midtrans.com/), pilih **Settings → Access Keys**, kemudian isi konfigurasi berikut di `.env` lokal:

   ```dotenv
   MIDTRANS_SERVER_KEY=
   MIDTRANS_CLIENT_KEY=
   MIDTRANS_IS_PRODUCTION=false
   ```

   Gunakan key Sandbox asli dengan awalan `SB-Mid-server-` dan `SB-Mid-client-`. Jangan mengirim Server Key melalui chat atau screenshot. Integrasi menolak mode Production dan tidak menggunakan key demo atau pembayaran simulasi yang langsung melunasi tagihan.
4. Jalankan `php artisan config:clear` lalu `php artisan midtrans:check`. Pemeriksaan ini hanya mengecek format konfigurasi, bukan validitas credential di server Midtrans.
5. Backup database terlebih dahulu, tinjau `php artisan migrate --pretend`, lalu jalankan `php artisan migrate`. Migration `2026_11_29_000001_add_midtrans_snap_attempts` menambah kolom status gateway, tabel percobaan pembayaran, dan kunci unik event. Migration lama tidak diedit. Rollback otomatis diblokir untuk mempertahankan riwayat keuangan.
6. Jalankan `php artisan serve --host=127.0.0.1 --port=8000`. Login sebagai admin untuk menerbitkan tagihan. Login sebagai orang tua pemilik tagihan, pilih **Tagihan → Lihat Pembayaran → Bayar melalui Midtrans Sandbox**.

Tidak ada akun admin baru atau password default yang dimasukkan ke database lokal oleh integrasi ini. Gunakan akun sah yang sudah tersedia; pembuatan akun admin memerlukan penetapan identitas pemilik akun.

## Webhook localhost

Midtrans membutuhkan URL HTTPS yang dapat dijangkau internet. Untuk pengujian, gunakan tunnel milik tim dengan TLS valid, misalnya ngrok ke port 8000. Jika alat tunnel memerlukan akun/token, masukkan sendiri token ke konfigurasi lokal yang tidak dilacak Git. Jangan mengunggah credential ke repositori.

Sebelum membuka tunnel, gunakan `APP_DEBUG=false`, `APP_URL=https://domain-tunnel-anda`, dan `php artisan config:clear`. Jangan mengekspos phpMyAdmin atau port MySQL. Port web saja yang dibutuhkan; data lokal dapat diakses melalui aplikasi publik sehingga gunakan database pengujian tanpa data pribadi untuk uji publik.

Pada dashboard Sandbox, atur Payment Notification URL di konfigurasi Payment menjadi:

```text
https://domain-tunnel-anda/api/midtrans/callback
```

Alamat di atas adalah pola konfigurasi, bukan URL tunnel yang telah aktif. Hentikan tunnel setelah pengujian. Jika URL berubah, perbarui dashboard. Endpoint alternatif `/midtrans/callback` memakai verifikasi yang sama. Hanya endpoint callback ini yang dikecualikan dari CSRF; permintaan token tetap memerlukan login dan CSRF.

## Alur pembayaran dan keamanan

- Token dibuat melalui POST `/pembayaran/{invoiceNumber}/snap-token`, bukan saat membuka halaman, mendaftarkan siswa, atau menerbitkan tagihan.
- Server mengambil nominal dari `invoices.amount`. Nominal dan status dari frontend diabaikan. Rupiah harus positif dan bulat.
- Pemilik tagihan harus cocok dengan akun orang tua. Jika tagihan terkait siswa, `students.parent_id` juga harus cocok. Admin dapat melihat transaksi tetapi tidak memulai Snap atas nama orang tua. Akun nonaktif ditolak.
- Order ID menggabungkan ID tagihan dan UUID. Invoice dikunci ketika membuat reservasi; permintaan ulang memakai token yang sama selama percobaan masih aktif.
- Setelah timeout pembuatan token, reservasi tetap disimpan. Permintaan berikutnya diblokir untuk mencegah order ganda. Jangan menghapus reservasi atau membuat pembayaran baru sebelum memeriksa dashboard Midtrans.
- Webhook wajib membawa signature SHA512 dari `order_id + status_code + gross_amount + ServerKey`. Signature kosong atau salah ditolak sebelum ada mutasi data.
- Karena signature tidak mencakup status transaksi, aplikasi mengambil status terbaru melalui API Midtrans server ke server. Nominal, order, transaction ID, status code, dan fraud status diperiksa lagi. Kegagalan API menghasilkan HTTP 503 agar callback dapat dicoba ulang.
- Perubahan invoice, payment, event, dan notifikasi dilakukan dalam satu transaksi database. Event unik dan kunci transaction ID mencegah penggandaan pencatatan. Notifikasi lama tidak menurunkan transaksi sukses atau refund.
- Callback JavaScript Snap hanya memulai pemeriksaan status lokal. Callback browser tidak pernah melunasi tagihan.
- Status akademik tetap mengikuti verifikasi admin. Pembayaran tidak otomatis menyetujui pendaftaran siswa.
- Konfirmasi kasir diblokir jika sudah ada percobaan Midtrans. Penghapusan tagihan yang memiliki riwayat pembayaran juga diblokir.

## Pemetaan status

| Status Midtrans | Status tagihan | Perlakuan |
| --- | --- | --- |
| pending | pending | Menunggu pembayaran |
| settlement | paid | Status code 200 dan fraud accept jika tersedia |
| capture | paid | Status code 200 dan fraud accept jika tersedia |
| deny, cancel, failure | cancelled | Dapat mencoba order baru setelah status terminal terverifikasi |
| expire | expired | Order baru hanya jika jatuh tempo tagihan belum lewat |
| refund | cancelled | Badge dana dikembalikan; tagihan tidak dapat dibayar ulang |
| partial_refund | paid | Badge dana dikembalikan sebagian; histori menyimpan refund_amount |

Nominal pada daftar tagihan merupakan nominal awal tagihan. Rekap dashboard memakai tagihan berstatus paid; rekap tersebut belum merupakan buku besar penerimaan bersih setelah refund sebagian. Histori transaksi dan event tetap tersedia untuk rekonsiliasi.

## Rekonsiliasi

Jika webhook terlambat atau terlewat, jalankan pada terminal admin:

```text
php artisan midtrans:sync BB-order-id-yang-tersimpan
```

Ambil order sebenarnya dari `payment_attempts.order_id`. Perintah ini mengambil status resmi, memvalidasi nominal, dan memakai pemrosesan yang sama seperti webhook. Tidak ada parameter untuk memaksa status lunas.

Jika Snap gagal sebelum token tersimpan dan Status API mengembalikan 404, itu belum cukup untuk menganggap tidak ada order: pengguna mungkin belum memilih metode pembayaran. Cocokkan order pada dashboard dan hubungi dukungan Midtrans bila perlu. Pemulihan token atau pembukaan blokir order ambigu memerlukan rekonsiliasi admin; aplikasi sengaja tidak mencoba membuat order kedua secara otomatis.

## Pengujian yang telah dijalankan

Pada 29 November 2026, seluruh 34 tes lulus dengan 338 assertion. Tes menggunakan SQLite `:memory:` dan gateway mock, tanpa memanggil API transaksi atau menggunakan uang sungguhan. Pengujian mencakup regresi informasi publik yang sudah ada, login, dashboard, pembuatan tagihan, akses silang akun, siswa milik akun lain, akun nonaktif, token berulang, nominal frontend, signature, status transaksi, refund, fraud challenge, outage, timeout, notifikasi ganda dan terlambat, serta pembatasan konfirmasi manual/penghapusan tagihan. Blade berhasil dikompilasi dan route pembayaran telah diperiksa.

Hasil tersebut tidak membuktikan koneksi MySQL, autentikasi credential Midtrans, tampilan popup Snap, pembayaran Sandbox sesungguhnya, atau pengiriman webhook melalui internet. Pengujian tersebut memerlukan key Sandbox dan URL HTTPS yang aktif. Tidak ada screenshot transaksi Midtrans yang direkayasa.

Untuk tes ulang: `php artisan test`. Hasil JUnit lokal tersedia pada `storage/app/private/midtrans-evidence/tests.xml`. Folder backup awal berada pada `storage/app/private/backups/20261129-184932`, termasuk salinan SQLite dan patch perubahan anggota kelompok sebelum integrasi.

## Skenario Sandbox setelah key tersedia

1. Buat tagihan uji memakai akun admin pada database pengujian; pastikan siswa dan orang tua saling terhubung.
2. Login orang tua, buka Snap, pilih metode pembayaran uji. Pastikan nominal sama dengan database dan order muncul di dashboard Sandbox.
3. Gunakan simulator resmi Midtrans sesuai metode pembayaran yang dipilih. Uji sukses, pending, deny/cancel, dan expire pada order terpisah. Jangan memakai aplikasi perbankan atau uang nyata.
4. Periksa log pengiriman notifikasi pada dashboard dan HTTP 200 dari endpoint. Pastikan status invoice, payments, payment_attempts, dan daftar tagihan admin/orang tua konsisten.
5. Kirim ulang notifikasi melalui dashboard, lalu pastikan jumlah payment/notifikasi keberhasilan tidak bertambah.
6. Uji akun orang tua lain dan pastikan halaman, status, dan token tagihan ditolak.
7. Ambil screenshot asli popup Snap, dashboard Sandbox, histori aplikasi, dan status database; tutupi identitas pribadi dan jangan tampilkan Access Keys.

## Sinkronisasi database yang ditunda

Metode awal yang sesuai untuk tim kuliah adalah migration yang konsisten di Git ditambah salinan SQL yang dibagikan secara privat. Minta teman melakukan phpMyAdmin → Export → Custom → SQL, menyertakan struktur, data, dan tabel migrations tanpa DROP/CREATE DATABASE. Backup lokal, import ke database baru terpisah, bandingkan schema dan jumlah record, baru rencanakan perpindahan koneksi setelah hasil diverifikasi. Jangan menimpa SQLite atau data penting. Database MySQL bersama belum dibuat atau dibeli; pilih penyedia setelah tim menyetujui biaya dan akses TLS serta allowlist/VPN. Credential tetap di `.env` masing-masing, dengan user database terbatas, bukan root publik.

## Referensi resmi

- [Midtrans PHP SDK](https://github.com/Midtrans/midtrans-php)
- [Notifikasi dan verifikasi status Midtrans](https://docs.midtrans.com/docs/https-notification-webhooks)
- [Praktik pemrosesan notifikasi](https://docs.midtrans.com/reference/best-practices-to-handle-notification)
- [Get Transaction Status](https://docs.midtrans.com/reference/get-transaction-status)
