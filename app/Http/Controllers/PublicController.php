<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Gallery;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Tutor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    /**
     * Beranda Publik
     */
    public function index()
    {
        $programs = Program::where('is_active', true)->orderBy('is_featured', 'desc')->take(6)->get();
        $tutors = Tutor::where('is_published', true)->where('is_active', true)->with('user')->take(4)->get();
        $galleries = Gallery::where('is_published', true)->latest()->take(6)->get();
        $products = Product::where('is_active', true)->take(4)->get();

        $stats = [
            'students' => Student::where('status', 'active')->count(),
            'tutors' => Tutor::where('is_active', true)->count(),
            'programs' => Program::where('is_active', true)->count(),
        ];

        return view('public.index', compact('programs', 'tutors', 'galleries', 'products', 'stats'));
    }

    /**
     * Tentang BIMBA BRAVO
     */
    public function about()
    {
        $tutors = Tutor::where('is_published', true)->where('is_active', true)->with('user')->get();

        return view('public.about', compact('tutors'));
    }

    /**
     * Daftar Program Bimbel
     */
    public function programs(Request $request)
    {
        $category = $request->query('category');
        $query = Program::where('is_active', true);

        if ($category && in_array($category, ['calistung', 'sd', 'smp', 'privat_sd'])) {
            $query->where('category', $category);
        }

        $programs = $query->orderBy('is_featured', 'desc')->get();

        return view('public.programs', compact('programs', 'category'));
    }

    /**
     * Detail Program Bimbel
     */
    public function programDetail($slug)
    {
        $program = Program::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $schedules = Schedule::where('program_id', $program->id)->where('is_published', true)->with(['tutor.user', 'bimbaClass'])->chronological()->get();
        $otherPrograms = Program::where('id', '!=', $program->id)->where('is_active', true)->take(3)->get();

        return view('public.program-detail', compact('program', 'schedules', 'otherPrograms'));
    }

    /**
     * Informasi Tutor Publik
     */
    public function tutors()
    {
        $tutors = Tutor::where('is_published', true)->where('is_active', true)->with('user')->get();

        return view('public.tutors', compact('tutors'));
    }

    /**
     * Jadwal Bimbingan Publik
     */
    public function schedule(Request $request)
    {
        $query = Schedule::where('is_published', true)->with(['program', 'tutor.user', 'bimbaClass']);

        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        if ($request->filled('day')) {
            $query->where('day_of_week', $request->day);
        }

        if ($request->filled('mode')) {
            $query->where('learning_mode', $request->mode);
        }

        $schedules = $query->chronological()->get();
        $programs = Program::where('is_active', true)->get();

        return view('public.schedule', compact('schedules', 'programs'));
    }

    /**
     * Form Pendaftaran Siswa Baru
     */
    public function registration(Request $request)
    {
        if (! Auth::check()) {
            session()->put('url.intended', route('public.registration', ['program' => $request->query('program')]));

            return redirect()->route('login')->with('info', 'Silakan masuk ke akun Anda atau buat akun terlebih dahulu untuk mendaftarkan siswa baru.');
        }

        $programs = Program::where('is_active', true)->whereNotNull('registration_fee')->get();
        $selectedProgramId = $request->query('program');

        return view('public.registration', compact('programs', 'selectedProgramId'));
    }

    /**
     * Simpan Pendaftaran Siswa Baru
     */
    public function storeRegistration(Request $request)
    {
        if ($request->filled('program_id') && Program::whereKey($request->input('program_id'))->whereNull('registration_fee')->exists()) {
            return back()->withInput()->with('error', 'Hubungi admin untuk mengonfirmasi ketentuan pendaftaran program ini.');
        }
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Sesi Anda telah berakhir. Silakan masuk terlebih dahulu.');
        }
        $validated = $request->validate([
            // Data Orang Tua
            'parent_name' => 'required|string|max:255',
            'parent_email' => 'required|email|max:255',
            'parent_phone' => 'required|string|max:20',
            'parent_occupation' => 'nullable|string|max:100',
            'parent_address' => 'required|string|max:500',
            // Data Calon Siswa
            'program_id' => 'required|exists:programs,id',
            'full_name' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:50',
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'required|date|before:today',
            'school_origin' => 'nullable|string|max:200',
            'school_grade' => 'nullable|string|max:50',
            'learning_mode' => 'required|in:offline,online',
            'notes' => 'nullable|string|max:500',
        ], [
            'parent_name.required' => 'Nama orang tua/wali wajib diisi.',
            'parent_email.required' => 'Email orang tua wajib diisi.',
            'parent_phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'parent_address.required' => 'Alamat domisili wajib diisi.',
            'program_id.required' => 'Silakan pilih program bimbingan belajar.',
            'full_name.required' => 'Nama lengkap calon siswa wajib diisi.',
            'gender.required' => 'Jenis kelamin siswa wajib dipilih.',
            'birth_date.required' => 'Tanggal lahir siswa wajib diisi.',
            'learning_mode.required' => 'Pilih mode bimbingan (Tatap Muka / Online).',
        ]);

        $program = Program::where('is_active', true)->findOrFail($validated['program_id']);

        $registrationNumber = DB::transaction(function () use ($validated, $program) {
            $user = Auth::user();

            // Update parent contact info if provided
            if (! empty($validated['parent_name'])) {
                $user->update(['name' => $validated['parent_name']]);
            }
            if (! empty($validated['parent_phone'])) {
                $user->update(['phone' => $validated['parent_phone']]);
            }

            if ($user->parentProfile) {
                $user->parentProfile->update([
                    'address' => $validated['parent_address'],
                    'occupation' => $validated['parent_occupation'] ?? $user->parentProfile->occupation,
                    'whatsapp_number' => $validated['parent_phone'] ?? $user->parentProfile->whatsapp_number,
                ]);
            } else {
                $user->parentProfile()->create([
                    'address' => $validated['parent_address'],
                    'occupation' => $validated['parent_occupation'] ?? null,
                    'whatsapp_number' => $validated['parent_phone'] ?? $user->phone,
                ]);
            }

            // Generate registration number: REG-YYYYMM-XXXX
            $datePrefix = Carbon::now()->format('Ym');
            $regNumber = 'REG-'.$datePrefix.'-'.strtoupper((string) \Illuminate\Support\Str::uuid());

            // Create student record with status 'pending'
            $student = Student::create([
                'parent_id' => $user->id,
                'program_id' => $program->id,
                'registration_number' => $regNumber,
                'full_name' => $validated['full_name'],
                'nickname' => $validated['nickname'] ?? null,
                'gender' => $validated['gender'],
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'],
                'school_origin' => $validated['school_origin'] ?? null,
                'school_grade' => $validated['school_grade'] ?? null,
                'learning_mode' => $validated['learning_mode'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            // Create registration invoice if registration fee > 0
            if ($program->registration_fee > 0) {
                $invNumber = sprintf('INV-REG-%s-%04d', $datePrefix, $student->id);
                $invoice = Invoice::create([
                    'invoice_number' => $invNumber,
                    'user_id' => $user->id,
                    'student_id' => $student->id,
                    'program_id' => $program->id,
                    'type' => 'pendaftaran',
                    'title' => 'Biaya Pendaftaran: '.$program->name.' ('.$student->full_name.')',
                    'amount' => $program->registration_fee,
                    'due_date' => Carbon::now()->addDays(3),
                    'status' => 'unpaid',
                ]);
            }

            return $regNumber;
        });

        return redirect()->route('public.registration.success', ['regNumber' => $registrationNumber])
            ->with('success', 'Formulir pendaftaran berhasil dikirim! Silakan periksa detail pendaftaran Anda di bawah ini.');
    }

    /**
     * Halaman Sukses Pendaftaran & Status
     */
    public function registrationSuccess($regNumber)
    {
        $student = Student::where('registration_number', $regNumber)->with(['parent', 'program'])->firstOrFail();
        abort_unless(Auth::check() && (Auth::id() === $student->parent_id || Auth::user()->role === 'admin'), 403);
        $invoice = Invoice::where('student_id', $student->id)->where('type', 'pendaftaran')->latest()->first();

        return view('public.registration-success', compact('student', 'invoice'));
    }

    /**
     * Katalog Produk & Modul
     */
    public function products()
    {
        $products = Product::where('is_active', true)->get();

        return view('public.products', compact('products'));
    }

    /**
     * Detail Produk
     */
    public function productDetail($slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $otherProducts = Product::where('id', '!=', $product->id)->where('is_active', true)->take(3)->get();

        return view('public.product-detail', compact('product', 'otherProducts'));
    }

    /**
     * Order Produk & Buat Tagihan QRIS
     */
    public function orderProduct(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        if ($product->price === null) {
            return back()->with('warning', 'Harga produk belum dikonfirmasi. Silakan hubungi Bimba Bravo.');
        }

        if (! Auth::check()) {
            session()->put('url.intended', route('public.products.show', $slug));

            return redirect()->route('login')->with('info', 'Silakan masuk ke akun Anda atau buat akun terlebih dahulu untuk memesan modul belajar.');
        }

        $validated = $request->validate([
            'buyer_address' => 'required|string|max:500',
            'buyer_phone' => 'nullable|string|max:20',
        ], [
            'buyer_address.required' => 'Alamat lengkap pengiriman modul wajib diisi.',
        ]);

        $user = Auth::user();
        if (! empty($validated['buyer_phone']) && empty($user->phone)) {
            $user->update(['phone' => $validated['buyer_phone']]);
        }

        $invNumber = 'INV-PRD-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
        $invoice = Invoice::create([
            'invoice_number' => $invNumber,
            'user_id' => $user->id,
            'product_id' => $product->id,
            'type' => 'produk',
            'title' => 'Pembelian Modul: '.$product->name,
            'amount' => $product->price,
            'due_date' => Carbon::now()->addDays(2),
            'status' => 'unpaid',
        ]);

        return redirect()->route('payment.show', ['invoiceNumber' => $invoice->invoice_number])
            ->with('success', 'Pesanan modul berhasil dibuat! Silakan lanjutkan pembayaran melalui Midtrans Sandbox.');
    }

    /**
     * Galeri & Kegiatan
     */
    public function gallery(Request $request)
    {
        $category = $request->query('category');
        $query = Gallery::where('is_published', true);

        if ($category) {
            $query->where('category', $category);
        }

        $galleries = $query->latest()->paginate(12)->withQueryString();
        $categories = Gallery::where('is_published', true)->distinct()->pluck('category');

        return view('public.gallery', compact('galleries', 'categories', 'category'));
    }

    public function galleryShow(Gallery $gallery)
    {
        abort_unless($gallery->is_published, 404);

        return view('public.gallery-show', compact('gallery'));
    }

    /**
     * Kontak & Jam Operasional
     */
    public function contact()
    {
        return view('public.contact');
    }

    /**
     * Simpan Kritik & Saran
     */
    public function storeFeedback(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'subject.required' => 'Subjek kritik atau saran wajib diisi.',
            'message.required' => 'Pesan kritik atau saran tidak boleh kosong.',
        ]);

        Feedback::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'baru',
        ]);

        return back()->with('success', 'Terima kasih atas kritik dan saran yang Anda sampaikan! Tim manajemen BIMBA BRAVO akan segera meninjau pesan Anda.');
    }
}
