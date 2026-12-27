# Railway

Konfigurasi railway.json menggunakan image Laravel yang sama dari Dockerfile.vercel; nama file tersebut tidak mengikat runtime ke Vercel. Docker membangun Composer dan Vite lalu menjalankan FrankenPHP sesuai PORT. Healthcheck /up hanya memeriksa framework, bukan kelengkapan database atau akun.

1. New Project > Deploy from GitHub repo > shxxdelgith/bimba-bravo, branch main.
2. Dalam proyek yang sama: New > Database > MySQL. Pertahankan nama service MySQL agar reference di bawah sesuai.
3. Pada service aplikasi > Variables, tambahkan APP_KEY (key hosting yang stabil), APP_URL (domain HTTPS Railway), dan referensi berikut melalui Raw Editor:

```dotenv
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
```

Jangan masukkan key asli ke GitHub. Jangan memakai IP localhost Laragon. Database akun dan data lokal tidak otomatis ikut deploy. APP_KEY bisa dibuat dengan php artisan key:generate --show dan diisi langsung di Railway.

4. Setelah memastikan MySQL yang dituju database hosting baru (atau sudah dibackup bila berisi data), tambahkan Pre-deploy Command `php artisan migrate --force` di Settings. Tidak ada migrate:fresh/db:wipe/seeder otomatis dalam konfigurasi ini. Admin dan data awal perlu disiapkan secara terpisah; jangan memakai kredensial contoh seeder untuk hosting publik.
5. Settings > Networking > Generate Domain (port sesuai PORT, default 8080), kemudian isi APP_URL sesuai domain HTTPS tersebut.
6. Isi tiga key Midtrans Sandbox secara aman di Variables. Atur notification URL Midtrans ke https://DOMAIN/api/midtrans/callback dan uji lagi.

Sebelum upload foto/modul/data siswa: pasang penyimpanan permanen dan verifikasi hak akses file. Upload sekarang masih menggunakan disk lokal dan belum aman terhadap redeploy tanpa volume/object storage. Jangan anggap deploy berhasil berarti data lokal sudah dipindahkan. Uji login dan transaksi setelah database dimigrasikan, admin disiapkan dan key diisi.

Status saat konfigurasi ditambahkan: belum terhubung akun Railway, belum dibuat database online, belum diuji deployment Railway. Proyek lokal tidak diubah database-nya.

Referensi: https://railway.com/guides/laravel dan https://docs.railway.com/config-as-code/reference.
