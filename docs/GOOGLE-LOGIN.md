# Login Google

Alur server OAuth authorization code, state acak sekali pakai dengan kedaluwarsa 10 menit, token ditukar server ke Google lalu profil diambil melalui endpoint HTTPS userinfo. Aplikasi tidak menerima identitas Google langsung dari browser atau menyimpan access token. Akun baru berperan parent. Akun parent aktif dengan Gmail atau domain Workspace yang disahkan Google dapat ditautkan lewat email yang terverifikasi. Email pihak ketiga pada akun lama perlu memakai login password; admin/tutor tidak ditautkan otomatis. Identitas sub disimpan unik. Akun nonaktif tidak dapat login.

## Aktivasi di Google Cloud dan Railway

1. Buka https://console.cloud.google.com/ dan buat/pilih proyek BIMBA BRAVO.
2. Google Auth Platform: isi Branding (nama aplikasi, email dukungan/kontak), Audience sesuai akun yang akan memakai aplikasi. Untuk pengujian External/Testing, tambahkan email uji yang diperlukan.
3. Clients > Create client > Web application. Authorized redirect URI harus tepat `https://bimba-bravo.up.railway.app/auth/google/callback`.
4. Isi service aplikasi Railway Variables: GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, GOOGLE_REDIRECT_URI. Simpan secret hanya di Railway/.env lokal. Jangan kirim ke chat/GitHub.
5. Pastikan APP_URL=https://bimba-bravo.up.railway.app, APP_DEBUG=false, WHATSAPP_OTP_REQUIRED=false. Deploy commit terbaru; migration menambahkan google_id tanpa menghapus data.
6. Tombol Lanjutkan dengan Google hanya muncul setelah ketiga konfigurasi Google diisi. Uji pendaftaran akun parent baru, login ulang, pembatalan, dan akun nonaktif. Pembuatan akun Google tidak otomatis mendaftarkan siswa; lanjut isi formulir pendaftaran anak dan nomor WhatsApp kontak.

Status: implementasi dan pengujian otomatis tersedia. Autentikasi Google nyata belum diuji karena kredensial OAuth belum diberikan. Login password tetap tersedia. Membuat akun Google tidak menghasilkan verifikasi nomor WhatsApp.

Referensi: https://developers.google.com/identity/protocols/oauth2/web-server dan https://developers.google.com/identity/sign-in/web/backend-auth.
