<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Http};
use Illuminate\Support\Str;

class GoogleLoginController extends Controller
{
    private function ready(): bool
    {
        return (bool) (config('services.google.client_id') && config('services.google.client_secret') && config('services.google.redirect'));
    }

    public function redirect(Request $request)
    {
        if (! $this->ready()) {
            return redirect()->route('login')->with('error', 'Login Google belum tersedia. Silakan gunakan email dan kata sandi.');
        }
        $state = Str::random(64);
        $request->session()->put('google_login', ['state' => $state, 'until' => time() + 600]);
        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'), 'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code', 'scope' => 'openid email profile', 'state' => $state, 'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request)
    {
        $state = $request->session()->pull('google_login');
        if (! $this->ready() || ! $state || $state['until'] <= time() || ! is_string($request->query('state')) || ! hash_equals($state['state'], $request->query('state')) || ! is_string($request->query('code'))) {
            return redirect()->route('login')->with('error', 'Login Google dibatalkan atau sesi kedaluwarsa. Silakan coba lagi.');
        }
        try {
            $token = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'), 'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect'), 'code' => $request->query('code'), 'grant_type' => 'authorization_code',
            ]);
            if (! $token->successful() || ! is_string($token->json('access_token'))) {
                throw new \RuntimeException;
            }
            $response = Http::withToken($token->json('access_token'))->timeout(15)->get('https://openidconnect.googleapis.com/v1/userinfo');
            $identity = $response->json();
            if (! $response->successful() || ! is_array($identity) || ($identity['email_verified'] ?? false) !== true || empty($identity['sub']) || ! filter_var($identity['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException;
            }
            $email = strtolower($identity['email']);
            $user = DB::transaction(function () use ($identity, $email) {
                $user = User::where('google_id', $identity['sub'])->lockForUpdate()->first();
                if (! $user) {
                    $user = User::whereRaw('LOWER(email) = ?', [$email])->lockForUpdate()->first();
                    if ($user && ($user->role !== 'parent' || ! $user->is_active || $user->google_id || (! str_ends_with($email, '@gmail.com') && empty($identity['hd'])))) {
                        throw new \RuntimeException;
                    }
                    if (! $user) {
                        $user = User::create(['name' => $identity['name'] ?? $email, 'email' => $email, 'password' => Str::random(64), 'role' => 'parent', 'is_active' => true]);
                        $user->parentProfile()->create([]);
                    }
                    $user->forceFill(['google_id' => $identity['sub'], 'email_verified_at' => now()])->save();
                }
                if ($user->role !== 'parent' || ! $user->is_active) {
                    throw new \RuntimeException;
                }
                return $user;
            });
        } catch (\Throwable) {
            return redirect()->route('login')->with('error', 'Login Google belum berhasil. Untuk akun admin/tutor atau akun yang dibatasi, gunakan email dan kata sandi.');
        }
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('parent.dashboard');
    }
}
