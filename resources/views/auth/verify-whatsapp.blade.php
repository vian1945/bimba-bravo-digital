@extends('layouts.public')
@section('title', 'Verifikasi WhatsApp')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-6">
<div class="bimba-card p-4 shadow-sm">
    <h4 class="fw-bold">Verifikasi Nomor WhatsApp</h4>
    <p>Verifikasi nomor Anda sebelum membuat akun BIMBA BRAVO.</p>
    @foreach(['error' => 'danger', 'success' => 'success'] as $key => $style)
        @if(session($key))<div class="alert alert-{{ $style }}">{{ session($key) }}</div>@endif
    @endforeach
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('whatsapp.send') }}">
        @csrf
        <label for="phone" class="form-label">Nomor WhatsApp aktif</label>
        <input id="phone" name="phone" type="tel" autocomplete="tel" class="form-control mb-3" value="{{ old('phone', session('wa_challenge.phone')) }}" placeholder="081234567890" required>
        <label class="d-block mb-3"><input type="checkbox" name="consent" value="1" required> Saya meminta kode verifikasi dikirim ke nomor WhatsApp ini.</label>
        <button class="btn btn-success" type="submit">{{ session('wa_challenge') ? 'Kirim Ulang Kode' : 'Kirim Kode WhatsApp' }}</button>
    </form>
    @if(session('wa_challenge'))
    <form method="POST" action="{{ route('whatsapp.check') }}" class="mt-4">
        @csrf
        <label for="code" class="form-label">Kode 6 digit dari WhatsApp</label>
        <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" class="form-control mb-3" required>
        <button class="btn btn-bimba-primary" type="submit">Verifikasi dan Lanjut Daftar</button>
        <p class="small text-muted mt-2">Kode berlaku 5 menit, maksimal 5 percobaan. Jangan bagikan kode kepada siapa pun.</p>
    </form>
    @endif
    <a href="{{ route('login') }}" class="d-block mt-3">Sudah punya akun? Masuk</a>
</div></div></div></div>
@endsection
