# Verifikasi WhatsApp sebelum pembuatan akun

Implementasi menggunakan Meta Cloud API dan template AUTHENTICATION dengan tombol salin kode. Nomor penerima boleh memakai WhatsApp biasa. Pengirim membutuhkan Phone Number ID, access token, dan template yang disetujui Meta. Rujukan: https://developers.facebook.com/docs/graph-api/reference/whats-app-business-hsm/ dan https://developers.facebook.com/docs/whatsapp/cloud-api/guides/send-message-templates/.

Status: kode aplikasi sudah disiapkan; pengiriman nyata belum diuji karena akun API belum tersedia. WHATSAPP_OTP_REQUIRED=false mempertahankan pendaftaran saat ini. Jangan mengklaim verifikasi nomor aktif sebelum kredensial tersedia dan pengiriman berhasil diuji.

Alur saat diaktifkan: /register mengarah ke /verifikasi-whatsapp. Pengguna memasukkan nomor Indonesia dan meminta kode. Server menghasilkan 6 digit, mengirim template, lalu hanya menyimpan hash kode dalam sesi server. Batas berlaku 5 menit, maksimal 5 percobaan, jeda pengiriman nomor 60 detik, serta pembatasan permintaan per IP. Verifikasi terikat sesi, berlaku 10 menit untuk menyelesaikan akun, dan dikonsumsi setelah akun dibuat. Nomor POST frontend tidak bisa mengganti nomor yang sudah diverifikasi. Kode tidak dikirim ke browser atau log aplikasi. Respons provider diterima tidak membuktikan pesan telah sampai ke penerima.

Pada Railway service bimba-bravo, isi Variables WHATSAPP_ACCESS_TOKEN, WHATSAPP_PHONE_NUMBER_ID, WHATSAPP_OTP_TEMPLATE, WHATSAPP_TEMPLATE_LANGUAGE sesuai template yang disetujui. WHATSAPP_GRAPH_VERSION default v27.0. Jangan commit token. Uji melalui /verifikasi-whatsapp dengan nomor yang diizinkan Meta untuk akun pengujian. Setelah berhasil, isi WHATSAPP_OTP_REQUIRED=true dan deploy untuk mewajibkan verifikasi sebelum pembuatan akun.

SESSION_DRIVER dan CACHE_STORE harus memakai database/Redis bersama, bukan array atau file antar-instance. Alur memakai session blocking dan limiter bersama. Pesan dibatasi untuk permintaan OTP pengguna dengan checkbox persetujuan; tidak digunakan untuk broadcast. Tidak ada pengiriman sungguhan yang dilakukan selama tes otomatis; Http::fake hanya digunakan di pengujian.

Akun lama tetap dapat login. OTP pembuatan akun ini bukan fitur login OTP atau pemulihan password. Template konfirmasi pendaftaran dan pembayaran merupakan kebutuhan berbeda.
