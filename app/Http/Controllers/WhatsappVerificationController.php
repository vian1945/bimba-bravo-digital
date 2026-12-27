<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Http, RateLimiter};
use Illuminate\Validation\ValidationException;

class WhatsappVerificationController extends Controller
{
    public static function verifiedPhone(Request $request): ?string
    {
        $verification = $request->session()->get('wa_verified');
        return is_array($verification) && $verification['until'] > time() ? $verification['phone'] : null;
    }

    public function show(Request $request)
    {
        if (self::verifiedPhone($request)) {
            return redirect()->route('register');
        }
        return view('auth.verify-whatsapp');
    }

    public function send(Request $request)
    {
        $request->validate(['phone' => 'required|string|max:25', 'consent' => 'accepted']);
        $phone = preg_replace('/[\s()+-]/', '', $request->input('phone'));
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }
        if (! preg_match('/\A628\d{8,11}\z/', $phone)) {
            throw ValidationException::withMessages(['phone' => 'Masukkan nomor WhatsApp Indonesia yang valid.']);
        }
        if (! config('whatsapp.token') || ! config('whatsapp.phone_id') || ! config('whatsapp.template')) {
            return back()->withInput($request->only('phone'))->with('error', 'Verifikasi WhatsApp belum tersedia. Silakan hubungi admin untuk bantuan pendaftaran.');
        }
        $key = 'wa-otp:'.hash('sha256', $phone);
        if (RateLimiter::tooManyAttempts($key, 1)) {
            return back()->with('error', 'Tunggu 60 detik sebelum meminta kode baru.');
        }
        RateLimiter::hit($key, 60);
        $request->session()->forget(['wa_challenge', 'wa_verified']);
        $code = (string) random_int(100000, 999999);
        try {
            $result = Http::withToken(config('whatsapp.token'))->timeout(15)->post(
                'https://graph.facebook.com/'.config('whatsapp.version').'/'.config('whatsapp.phone_id').'/messages', [
                    'messaging_product' => 'whatsapp', 'to' => $phone, 'type' => 'template',
                    'template' => ['name' => config('whatsapp.template'), 'language' => ['code' => config('whatsapp.language')],
                        'components' => [
                            ['type' => 'body', 'parameters' => [['type' => 'text', 'text' => $code]]],
                            ['type' => 'button', 'sub_type' => 'url', 'index' => '0', 'parameters' => [['type' => 'text', 'text' => $code]]],
                        ]],
                ]);
            if (! $result->successful() || ! $result->json('messages.0.id')) {
                throw new \RuntimeException('Provider rejected request');
            }
        } catch (\Throwable) {
            return back()->withInput($request->only('phone'))->with('error', 'Kode belum dapat dikirim. Periksa nomor atau hubungi admin.');
        }
        $request->session()->put('wa_challenge', ['phone' => $phone, 'hash' => Hash::make($code), 'until' => time() + 300, 'attempts' => 0]);
        return redirect()->route('whatsapp.verify')->with('success', 'Permintaan kode diterima WhatsApp. Periksa pesan masuk Anda; kode berlaku 5 menit.');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);
        $challenge = $request->session()->get('wa_challenge');
        if (! $challenge || $challenge['until'] <= time() || $challenge['attempts'] >= 5) {
            $request->session()->forget('wa_challenge');
            throw ValidationException::withMessages(['code' => 'Kode kedaluwarsa atau batas percobaan tercapai. Minta kode baru.']);
        }
        $challenge['attempts']++;
        $request->session()->put('wa_challenge', $challenge);
        if (! Hash::check($request->input('code'), $challenge['hash'])) {
            throw ValidationException::withMessages(['code' => 'Kode verifikasi tidak cocok.']);
        }
        $request->session()->forget('wa_challenge');
        $request->session()->put('wa_verified', ['phone' => $challenge['phone'], 'until' => time() + 600]);
        $request->session()->regenerate();
        return redirect()->route('register')->with('success', 'Nomor WhatsApp terverifikasi. Lengkapi akun dalam 10 menit.');
    }
}
