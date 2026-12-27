# Deploy BIMBA BRAVO ke Vercel

Konfigurasi container mengikuti https://vercel.com/kb/guide/laravel-php-with-docker dan https://vercel.com/changelog/deploy-a-container-from-a-plain-dockerfile.

## Pengaturan import

- Repository: shxxdelgith/bimba-bravo, branch main.
- Root Directory: ./
- Application Preset: Container. Dockerfile.vercel mengambil prioritas atas deteksi Vite.
- Build Command, Install Command, Output Directory: matikan override / biarkan default container. Jangan isi dist atau public/build sebagai situs statis.
- Image memasang PHP dan dependency Composer, membangun Vite, lalu melayani Laravel dari public/index.php. Source, .env, SQLite lokal, backup, dan dokumen privat tidak masuk image.

## Konfigurasi yang wajib disediakan sebelum digunakan

Isi melalui Vercel Settings > Environment Variables, bukan GitHub atau chat:

| Key | Nilai |
| --- | --- |
| APP_KEY | Key aplikasi hosting yang dibuat sekali dan disimpan aman |
| APP_URL | URL HTTPS deployment yang dipakai |
| DB_HOST | Host database MySQL online, bukan localhost |
| DB_PORT | Port dari penyedia MySQL |
| DB_DATABASE | Nama database online |
| DB_USERNAME | User khusus aplikasi dengan akses database ini saja |
| DB_PASSWORD | Password dari penyedia database |
| MIDTRANS_SERVER_KEY | Server key Sandbox |
| MIDTRANS_CLIENT_KEY | Client key Sandbox |
| MIDTRANS_SIGNATURE_KEY | Signature secret Sandbox |

Default container: production, debug mati, cookie secure, MySQL, session/cache database, queue sync, log stderr, dan Midtrans Sandbox. Konfigurasikan TLS database sesuai penyedia melalui MYSQL_ATTR_SSL_CA (path sertifikat yang tersedia di container). Jangan menonaktifkan verifikasi TLS untuk mengakali koneksi.

Database Laragon dan akun admin lokal tidak otomatis pindah ke hosting. Backup sumber sebelum menyalin data ke database online; jangan migrate:fresh/db:wipe. Setelah kredensial dan backup siap, jalankan migrate --force sebagai langkah rilis terpisah terhadap database online yang telah dikonfirmasi. Container tidak menjalankan migration atau seeder saat startup/build.

## Batasan yang belum diselesaikan

- Database online belum tersedia/dikonfirmasi. Login dan halaman yang membaca database belum dapat diuji online.
- Controller upload saat ini masih menyimpan foto/modul ke disk lokal. Disk container tidak permanen. Jangan unggah data siswa, foto atau modul penting di deployment ini sebelum integrasi object storage selesai; jangan anggap upload tersebut tersimpan aman.
- Belum ada Docker di laptop saat konfigurasi ditambahkan, sehingga image belum dibangun/diuji lokal. Deploy Vercel belum terverifikasi berhasil.
- Webhook Midtrans harus menunjuk https://DOMAIN/api/midtrans/callback setelah hosting siap; endpoint harus dapat diakses Midtrans tanpa layar login perlindungan deployment. Uji Sandbox lagi sebelum digunakan.
- Uji /up, halaman publik, login, kepemilikan tagihan, pembayaran, receipt dan penyimpanan permanen setelah database dan layanan pendukung siap.

Jika hanya perlu demonstrasi besok dari laptop, menjalankan Laravel lokal tetap menggunakan database dan file yang sudah ada; konfigurasi container ini tidak mengubah .env lokal.
