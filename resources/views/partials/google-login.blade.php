@if(config('services.google.client_id') && config('services.google.client_secret') && config('services.google.redirect'))
<a href="{{ route('google.login') }}" class="btn btn-outline-dark w-100 mb-3 py-2">Lanjutkan dengan Google</a>
<p class="text-muted small text-center">Untuk akun orang tua. Admin dan tutor menggunakan email dan kata sandi.</p>
@endif
