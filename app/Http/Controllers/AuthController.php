<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan Halaman Login
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Tampilkan Halaman Pendaftaran Akun Baru (Register)
     */
    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        if (config('whatsapp.required') && ! WhatsappVerificationController::verifiedPhone($request)) {
            return redirect()->route('whatsapp.verify');
        }
        return view('auth.register');
    }

    /**
     * Proses Pembuatan Akun Baru (Register)
     */
    public function register(Request $request)
    {
        $phone = WhatsappVerificationController::verifiedPhone($request);
        if (config('whatsapp.required') && ! $phone) {
            return redirect()->route('whatsapp.verify')->with('error', 'Verifikasi nomor WhatsApp terlebih dahulu.');
        }
        if (config('whatsapp.required')) {
            $request->merge(['phone' => $phone]);
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar. Silakan gunakan email lain atau langsung masuk.',
            'phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'parent',
            'is_active' => true,
        ]);

        // Buat profil orang tua
        $user->parentProfile()->create([
            'whatsapp_number' => $validated['phone'],
        ]);

        $request->session()->forget(['wa_verified', 'wa_challenge']);

        // Login otomatis setelah pendaftaran akun
        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectBasedOnRole($user)
            ->with('success', 'Akun berhasil dibuat! Selamat datang di BIMBA BRAVO Digital, '.$user->name.'.');
    }

    /**
     * Proses Login Pengguna
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'Akun Anda sedang dinonaktifkan oleh administrator. Silakan hubungi kantor BIMBA BRAVO.');
            }

            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user)
                ->with('success', 'Selamat datang kembali, '.$user->name.'!');
        }

        return back()->withInput($request->only('email', 'remember'))
            ->with('error', 'Email atau kata sandi yang Anda masukkan salah. Silakan coba lagi.');
    }

    /**
     * Proses Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Redirect Pengguna Sesuai Role
     */
    protected function redirectBasedOnRole(User $user)
    {
        return match ($user->role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'tutor' => redirect()->intended(route('tutor.dashboard')),
            'parent' => redirect()->intended(route('parent.dashboard')),
            default => redirect()->route('home'),
        };
    }
}
