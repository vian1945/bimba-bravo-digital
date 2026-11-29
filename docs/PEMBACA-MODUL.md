# Membaca modul di website

Orang tua membuka Belajar & Modul lalu Baca / Mulai Belajar. Reader memakai ZIP modul-01.zip sampai modul-11.zip yang sudah berada di storage/app/private pada volume Railway. Tidak perlu upload ulang, ekstraksi manual atau migration baru. Halaman diurutkan berdasarkan nama halaman-NNN.png; berkas lain tidak disajikan. Reader hanya memuat satu gambar per permintaan, mendukung halaman sebelumnya/berikutnya, lompat halaman dan perbesar dengan scroll.

Pemeriksaan izin menggunakan aturan unduhan yang sama: admin atau akun parent dengan siswa aktif pada program dan kelas terkait. Materi harus dipublikasikan untuk parent. Halaman reader maupun endpoint gambar memeriksa izin; gambar tidak mempunyai URL statis publik. Siswa menunggu verifikasi belum berhak membuka paket. Admin tetap perlu memeriksa data siswa sebelum mengaktifkan. Kegiatan membaca ini tidak mencatat nilai, absensi, atau menyelesaikan milestone secara otomatis.

Tes otomatis memeriksa autentikasi, akun tanpa siswa, siswa pending, akses aktif, halaman di luar rentang, gambar PNG, entri ZIP yang tidak diizinkan, dan penarikan publikasi. Tampilan HP perlu diperiksa pada deployment setelah selesai. Modul unduhan tetap tersedia.
