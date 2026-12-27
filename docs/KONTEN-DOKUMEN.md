# Konten dari dokumen BIMBA BRAVO

Sumber: SRS_BIMBA_BRAVO (5).docx, SDD_BIMBA_BRAVO (5).docx, dan PROPOSAL_BIMBA_BRAVO (2).docx yang diberikan pengguna pada 29 November 2026.

DatabaseSeeder melengkapi katalog Flashcard dan Worksheet selain Modul Pembelajaran dan Ular Tangga Pembelajaran. Dokumen menyebut jenis produk ini; file, harga dan stok belum diberikan, sehingga tidak diisi dengan nilai rekaan. Katalog tidak otomatis memberikan file unduhan.

Mata pelajaran program: Calistung mencakup membaca, menulis dan berhitung; SD mencakup Bahasa Inggris, Matematika, Bahasa Indonesia dan IPAS. Deskripsi IPAS menyatakan pengecualian kelas 1–2. Belum ada nilai atau materi siswa yang dibuat.

Seeder memakai firstOrCreate, sehingga pemanggilan berulang tidak menimpa data admin. Data program, kelas, jadwal dan profil dari konfigurasi proyek tetap dipakai. Jangan memakai PartnerProgramSeeder atau DummyProgramPriceSeeder sebagai pengganti: keduanya mengubah tarif/data yang ada.

Di Railway, setelah deployment commit terbaru selesai, jalankan `php artisan db:seed` melalui Console dan setujui konfirmasi production. Tidak ada data hosting yang diubah hanya dengan push GitHub.

Dokumen juga menetapkan kebutuhan email, materi privat, pembelian modul setelah pembayaran, hasil belajar dan perlindungan data. Penyebutan kebutuhan dalam dokumen bukan bukti fitur telah selesai diuji. Kesesuaian menyeluruh dengan SRS/SDD belum dinyatakan selesai. Contoh perbedaan yang perlu audit lanjutan: proyek memiliki login tutor, sedangkan dokumen menetapkan tutor sebagai data pengajar; controller materi masih memakai file lokal, sedangkan dokumen menghendaki akses privat. Jangan menghapus fitur tim atau menerbitkan file pribadi tanpa pemeriksaan lebih lanjut.

Data yang masih diperlukan: foto dan identitas tutor yang disetujui publikasi, foto galeri, berkas materi/modul, tarif resmi, data siswa beserta hubungan wali, nilai/absensi sebenarnya, dan format E-Rapor/sertifikat. Dokumen spesifikasi tidak menggantikan data operasional tersebut.
