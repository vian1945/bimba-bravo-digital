<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Parent as ParentControllers;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Tutor as TutorControllers;
use Illuminate\Support\Facades\Route;

Route::get('/foto-galeri/{gallery}', \App\Http\Controllers\GalleryPhotoController::class)->name('gallery.photo');

Route::get('/foto-tutor/{tutor}', \App\Http\Controllers\TutorPhotoController::class)->name('tutors.photo');

Route::get('/admin/students/{student}/photo', \App\Http\Controllers\StudentPhotoController::class)
    ->middleware(['auth', 'role:admin'])->name('admin.students.photo');

Route::get('/materi/{material}/unduh', \App\Http\Controllers\MaterialDownloadController::class)
    ->middleware(['auth', 'role:admin,parent'])->name('materials.download');
Route::middleware(['auth', 'role:admin,parent'])->group(function () {
    Route::get('/belajar/{material}', [\App\Http\Controllers\ModuleReaderController::class, 'show'])->name('materials.read');
    Route::get('/belajar/{material}/halaman/{page}', [\App\Http\Controllers\ModuleReaderController::class, 'image'])->whereNumber('page')->name('materials.page');
});

/*
|--------------------------------------------------------------------------
| Public Routes (Pengunjung)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/tentang', [PublicController::class, 'about'])->name('public.about');
Route::get('/program', [PublicController::class, 'programs'])->name('public.programs');
Route::get('/program/{slug}', [PublicController::class, 'programDetail'])->name('public.programs.show');
Route::get('/tutor', [PublicController::class, 'tutors'])->name('public.tutors');
Route::get('/jadwal', [PublicController::class, 'schedule'])->name('public.schedule');
Route::get('/daftar', [PublicController::class, 'registration'])->name('public.registration');
Route::post('/daftar', [PublicController::class, 'storeRegistration'])->name('public.registration.store');
Route::get('/daftar/sukses/{regNumber}', [PublicController::class, 'registrationSuccess'])->name('public.registration.success');
Route::get('/produk', [PublicController::class, 'products'])->name('public.products');
Route::get('/produk/{slug}', [PublicController::class, 'productDetail'])->name('public.products.show');
Route::post('/produk/{slug}/beli', [PublicController::class, 'orderProduct'])->name('public.products.order');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('public.gallery');
Route::get('/galeri/{gallery}', [PublicController::class, 'galleryShow'])->name('public.gallery.show');
Route::get('/kontak', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/kontak/saran', [PublicController::class, 'storeFeedback'])->name('public.feedback.store');

/*
|--------------------------------------------------------------------------
| Payment & Midtrans QRIS Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,parent'])->group(function () {
    Route::get('/pembayaran/{invoiceNumber}', [MidtransController::class, 'show'])->name('payment.show');
    Route::get('/pembayaran/{invoiceNumber}/status', [MidtransController::class, 'checkStatus'])->name('payment.status');
    Route::get('/pembayaran/{invoiceNumber}/struk', [MidtransController::class, 'receipt'])->name('payment.receipt');
    Route::post('/pembayaran/{invoiceNumber}/snap-token', [MidtransController::class, 'token'])->middleware('throttle:10,1')->name('payment.token');
});
Route::post('/api/midtrans/callback', [MidtransController::class, 'webhook'])->name('midtrans.webhook');
Route::post('/midtrans/callback', [MidtransController::class, 'webhook']);

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::middleware(['guest', 'throttle:15,1'])->group(function () {
    Route::get('/auth/google', [\App\Http\Controllers\GoogleLoginController::class, 'redirect'])->block(30, 30)->name('google.login');
    Route::get('/auth/google/callback', [\App\Http\Controllers\GoogleLoginController::class, 'callback'])->block(30, 30)->name('google.callback');
});
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->block(30, 30)->name('register.attempt');
Route::middleware('guest')->group(function () {
    Route::get('/verifikasi-whatsapp', [\App\Http\Controllers\WhatsappVerificationController::class, 'show'])->name('whatsapp.verify');
    Route::post('/verifikasi-whatsapp/kirim', [\App\Http\Controllers\WhatsappVerificationController::class, 'send'])->middleware('throttle:5,10')->block(30, 30)->name('whatsapp.send');
    Route::post('/verifikasi-whatsapp/cek', [\App\Http\Controllers\WhatsappVerificationController::class, 'verify'])->middleware('throttle:10,5')->block(30, 30)->name('whatsapp.check');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes (Role: admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Data Siswa
    Route::post('/students/{id}/approve', [Admin\StudentController::class, 'approve'])->name('students.approve');
    Route::resource('students', Admin\StudentController::class);

    // Data Tutor
    Route::resource('tutors', Admin\TutorController::class);

    // Program Bimbel
    Route::resource('programs', Admin\ProgramController::class);

    // Kelompok / Rombel Belajar
    Route::resource('classes', Admin\BimbaClassController::class);

    // Jadwal Bimbingan
    Route::resource('schedules', Admin\ScheduleController::class);

    // Absensi
    Route::get('/attendances', [Admin\AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances/{id}/correct', [Admin\AttendanceController::class, 'correct'])->name('attendances.correct');
    Route::get('/attendances/unrecorded', [Admin\AttendanceController::class, 'unrecorded'])->name('attendances.unrecorded');

    // Nilai & Progres Belajar
    Route::resource('grades', Admin\GradeController::class);
    Route::resource('progress', Admin\LearningProgressController::class);

    // Materi Pembelajaran
    Route::resource('materials', Admin\LearningMaterialController::class);

    // E-Rapor & Sertifikat
    Route::resource('report-cards', Admin\ReportCardController::class);
    Route::resource('certificates', Admin\CertificateController::class);

    // Tagihan & Pembayaran
    Route::post('/invoices/{id}/mark-paid', [Admin\InvoiceController::class, 'markAsPaid'])->name('invoices.mark-paid');
    Route::resource('invoices', Admin\InvoiceController::class);

    // Produk & Modul
    Route::resource('products', Admin\ProductController::class);

    // Galeri & Kegiatan
    Route::resource('galleries', Admin\GalleryController::class);

    // Kritik & Saran
    Route::get('/feedback', [Admin\FeedbackController::class, 'index'])->name('feedback.index');
    Route::get('/feedback/{id}', [Admin\FeedbackController::class, 'show'])->name('feedback.show');
    Route::post('/feedback/{id}/reply', [Admin\FeedbackController::class, 'reply'])->name('feedback.reply');
    Route::delete('/feedback/{id}', [Admin\FeedbackController::class, 'destroy'])->name('feedback.destroy');

    // Pengaturan Sistem
    Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');

    // Manajemen Akun & Role
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::post('/users/{id}/toggle-status', [Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/users/{id}/reset-password', [Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
});

/*
|--------------------------------------------------------------------------
| Tutor Routes (Role: tutor)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:tutor'])->prefix('tutor')->name('tutor.')->group(function () {
    Route::get('/dashboard', [TutorControllers\DashboardController::class, 'index'])->name('dashboard');

    // Jadwal Mengajar
    Route::get('/schedules', [TutorControllers\ScheduleController::class, 'index'])->name('schedules.index');

    // Siswa Binaan
    Route::get('/students', [TutorControllers\StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{id}', [TutorControllers\StudentController::class, 'show'])->name('students.show');

    // Absensi
    Route::get('/attendances', [TutorControllers\AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/create', [TutorControllers\AttendanceController::class, 'create'])->name('attendances.create');
    Route::post('/attendances', [TutorControllers\AttendanceController::class, 'store'])->name('attendances.store');

    // Nilai
    Route::resource('grades', TutorControllers\GradeController::class);

    // Progres Belajar
    Route::resource('progress', TutorControllers\LearningProgressController::class);

    // Materi Pembelajaran
    Route::resource('materials', TutorControllers\LearningMaterialController::class)->only(['index', 'create', 'store', 'destroy']);

    // Profil & Sandi
    Route::get('/profile', [TutorControllers\ProfileController::class, 'show'])->name('profile');
    Route::match(['post', 'put'], '/profile', [TutorControllers\ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Parent / Student Routes (Role: parent)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentControllers\DashboardController::class, 'index'])->name('dashboard');

    // Multi-Child Switcher & Profile
    Route::post('/students/{id}/switch', [ParentControllers\StudentController::class, 'switchChild'])->name('students.switch');
    Route::get('/students', [ParentControllers\StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{id}', [ParentControllers\StudentController::class, 'show'])->name('students.show');

    // Jadwal Belajar
    Route::get('/schedules', [ParentControllers\ScheduleController::class, 'index'])->name('schedules.index');

    // Riwayat Absensi
    Route::get('/attendances', [ParentControllers\AttendanceController::class, 'index'])->name('attendances.index');

    // Nilai & Evaluasi
    Route::get('/grades', [ParentControllers\GradeController::class, 'index'])->name('grades.index');

    // Progres Belajar
    Route::get('/progress', [ParentControllers\LearningProgressController::class, 'index'])->name('progress.index');

    // E-Rapor & Sertifikat
    Route::get('/report-cards', [ParentControllers\ReportCardController::class, 'index'])->name('report-cards.index');
    Route::get('/report-cards/{id}', [ParentControllers\ReportCardController::class, 'show'])->name('report-cards.show');
    Route::get('/certificates', [ParentControllers\CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{id}', [ParentControllers\CertificateController::class, 'show'])->name('certificates.show');

    // Materi & Modul
    Route::get('/materials', [ParentControllers\LearningMaterialController::class, 'index'])->name('materials.index');

    // Tagihan & QRIS
    Route::get('/invoices', [ParentControllers\InvoiceController::class, 'index'])->name('invoices');
    Route::get('/invoices/{id}', [ParentControllers\InvoiceController::class, 'show'])->name('invoices.show');

    // Kritik & Saran
    Route::get('/feedback', [ParentControllers\FeedbackController::class, 'index'])->name('feedback.index');
    Route::post('/feedback', [ParentControllers\FeedbackController::class, 'store'])->name('feedback.store');

    // Notifikasi
    Route::get('/notifications', [ParentControllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [ParentControllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [ParentControllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});
