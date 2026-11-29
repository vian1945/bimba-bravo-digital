# Bimba Bravo Digital

Sistem informasi bimbingan belajar berbasis Laravel 12 dan PHP 8.2+, dengan halaman publik, portal orang tua, portal tutor, dan pengelolaan admin.

## Menjalankan secara lokal

1. Jalankan `composer install`.
2. Salin `.env.example` ke `.env`, lalu jalankan `php artisan key:generate`.
3. Gunakan SQLite bawaan atau atur koneksi database dalam `.env`.
4. Jalankan `php artisan migrate --seed`.
5. Jalankan `php artisan serve`, kemudian buka alamat yang ditampilkan.

Halaman menggunakan CSS di `public/css` dan Bootstrap dari CDN. Jika mengembangkan aset Vite, jalankan `npm install` lalu `npm run dev` atau `npm run build`.

Seeder tidak membuat akun, siswa, tutor, nilai, transaksi, atau galeri contoh. Untuk admin lokal, daftarkan akun sendiri melalui `/register`, lalu lewat `php artisan tinker` ubah role akun yang kamu miliki menjadi admin:

```php
$user = App\Models\User::where('email', 'EMAIL_AKUN_YANG_KAMU_DAFTARKAN')->firstOrFail();
$user->update(['role' => 'admin']);
```

## Data lembaga

Pembaruan rincian program dari mitra dapat diterapkan dengan `php artisan db:seed --class=PartnerProgramSeeder`. Perintah ini mengatur SPP SD dan Calistung Rp135.000/bulan, memasukkan mata pelajaran per hari, serta menonaktifkan paket contoh lama tanpa menghapus data siswa atau transaksi. Jam tiap kelompok tetap mengikuti jadwal rinci di bawah. Pembagian mata pelajaran Jumat (Bahasa Inggris), Sabtu (Bahasa Indonesia/IPAS), Minggu (Matematika) masih sementara; kelas 1–2 tidak mendapatkan IPAS.

Untuk pratinjau dengan harga dummy, jalankan `php artisan db:seed --class=DummyProgramPriceSeeder`. Calistung memakai pendaftaran Rp150.000 dan SPP Rp350.000/bulan; SD memakai pendaftaran Rp150.000 dan SPP Rp400.000/bulan. Harga ini bukan tarif resmi. Seeder ini hanya mengisi biaya yang masih kosong dan tidak menimpa biaya yang sudah diatur admin.

Data dasar ada di `config/bimba.php`. Jadwal terbaru dari pesan mitra menjadi acuan utama; jadwal sementara dalam CATATAN PROYEK 1 tidak menggantikannya.

- Email: bimbabravo22@gmail.com.
- Instagram dan TikTok: bimba_bravo; Facebook: tautan yang diberikan mitra.
- Program Calistung serta Program SD kelas 1–6, tiga sesi per minggu, satu jam per sesi.
- Program SD mengikuti materi sekolah: Bahasa Inggris, Matematika, Bahasa Indonesia, IPAS. Kelas 1–2 tidak mendapatkan IPAS.
- Produk yang dikonfirmasi: modul dan ular tangga pembelajaran. Harga, stok, dan foto asli belum tersedia.

| Kelompok | Jumat | Sabtu | Minggu |
| --- | --- | --- | --- |
| Calistung | 13.00–14.00 | 13.00–14.00 | 10.00–11.00 |
| Kelas 1 | 13.00–14.00 | 13.00–14.00 | 11.00–12.00 |
| Kelas 2 | 13.00–14.00 | 14.00–15.00 | 10.00–11.00 |
| Kelas 3 | 13.00–14.00 | 13.00–14.00 | 11.00–12.00 |
| Kelas 4 | 13.00–14.00 | 15.00–16.00 | 11.00–12.00 |
| Kelas 5 | 15.00–16.00 | 12.00–13.00 | 12.00–13.00 |
| Kelas 6 | 15.00–16.00 | 14.00–15.00 | 13.00–14.00 |

Semua waktu WIB. Sesi Jumat pukul 13.00 berjalan bersamaan untuk kelompok yang tercantum.

Pengaturan admin menyimpan profil, kontak, tautan media sosial, visi/misi, sejarah, sambutan pemilik, dan pengumuman. Halaman publik membaca pengaturan tersebut. WhatsApp yang belum diisi dialihkan ke email untuk bantuan; jam administrasi dipisahkan dari jadwal les.

Biaya dan stok yang belum dikonfirmasi disimpan sebagai NULL, bukan angka nol. Pemesanan produk tanpa harga tidak menerbitkan tagihan. Data tutor, alamat, telepon, biaya, dokumen rapor/sertifikat/piagam, flashcard, worksheet, serta aset asli perlu dilengkapi oleh lembaga. Logo SVG yang sudah ada di repositori dipertahankan; belum ada lampiran logo pengganti.

Seeder dapat diulang tanpa menggandakan data awal dan tanpa menimpa suntingan admin. Pada database lama, `migrate --seed` menambahkan data awal yang belum ada; tidak menghapus data lama. Tinjau dan nonaktifkan konten demo lama melalui admin sebelum situs dipublikasikan. Jangan gunakan `migrate:fresh` pada database berisi data nyata.

## Pengujian

Jalankan `php artisan test`. Pengujian menggunakan SQLite dalam memori dan mencakup jadwal setiap kelompok, urutan/filter Minggu, data awal berulang, kontak publik, pengaturan admin, biaya belum tersedia, pendaftaran, jadwal anak, dan bentrok tutor.

Mekanisme pembayaran dan format dokumen final masih menunggu konfirmasi mitra. Integrasi Midtrans yang sudah ada dipertahankan; konfigurasi nyata harus disiapkan sebelum dipakai untuk transaksi.
