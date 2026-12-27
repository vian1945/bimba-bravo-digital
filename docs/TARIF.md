# Tarif mitra

Pengguna mengonfirmasi melalui screenshot chat: pendaftaran Rp100.000; SPP SD dan Calistung Rp135.000 per bulan. SMP Rp165.000 disebut pada chat, tetapi program SMP belum tersedia pada skema/form sekarang sehingga tidak ditambahkan sebagai program fiktif.

Biaya tambahan terpisah: rapor Calistung Rp45.000, seragam lengan pendek Rp95.000, lengan panjang Rp110.000, pendampingan ujian Rp100.000. Disimpan sebagai referensi config/fees.php; belum otomatis menjadi tagihan dan belum digabungkan dengan biaya pendaftaran karena pilihan/kewajibannya belum dikonfirmasi.

Untuk database hosting yang sudah berisi program, jalankan `php artisan tarif:sync` setelah deployment terbaru. Perintah hanya memperbarui harga program SD/Calistung, tidak mengubah jumlah atau status invoice lama. Pendaftaran baru membuat invoice Rp100.000 dari harga database dan menampilkan tombol pembayaran Midtrans. Aktivasi siswa tetap keputusan admin. Pendaftaran yang dibuat sebelum harga diisi tidak otomatis mendapat invoice baru; admin dapat membuat tagihan melalui menu tagihan setelah memeriksa agar tidak duplikat.

Untuk expo gunakan Midtrans Sandbox. Kesiapan di Railway perlu diperiksa dengan `php artisan midtrans:check`; hasil format key terisi belum membuktikan key valid atau webhook bekerja. Isi key Sandbox di Variables dan gunakan notification URL `https://bimba-bravo.up.railway.app/api/midtrans/callback`, kemudian uji satu pembayaran Sandbox dan pastikan invoice hanya dilunasi setelah notifikasi terverifikasi. Jangan memakai uang sungguhan. Tes lokal otomatis dan Sandbox sebelumnya tidak membuktikan konfigurasi hosting sudah benar.
