@extends('layouts.public')

@section('title', 'Kontak & Kritik Saran - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container text-center">
        <span class="badge-bimba-orange mb-2 d-inline-block">HUBUNGI KAMI</span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Kontak, Lokasi & Layanan Saran</h1>
        <p class="text-secondary max-w-lg mx-auto mb-0" style="max-width: 650px;">
            Kami selalu terbuka untuk mendengar masukan, kritik, maupun konsultasi kebutuhan bimbingan belajar putra-putri Anda.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <!-- Contact Info Column -->
        <div class="col-lg-5">
            <div class="bimba-card p-4 p-md-5 mb-4">
                <h4 class="fw-bold mb-4" style="color: var(--bb-text-primary);">Kantor Bimbingan Belajar</h4>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="stat-icon blue flex-shrink-0">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">Alamat Lembaga:</h6>
                        <p class="small text-secondary mb-0">{{ $institution['institution_address'] ?: 'Hubungi Bimba Bravo untuk informasi alamat.' }}</p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="stat-icon orange flex-shrink-0">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">WhatsApp Resmi:</h6>
                        <p class="small text-secondary mb-2">{{ $institution['institution_whatsapp'] ?: 'Nomor WhatsApp belum tersedia. Silakan hubungi melalui email.' }}</p>
                        <a href="{{ $contactUrl }}" class="btn btn-sm btn-bimba-soft-blue">
                            Hubungi Bimba Bravo
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="stat-icon yellow flex-shrink-0">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">Jam Operasional:</h6>
                        <p class="small text-secondary mb-0">{{ $institution['operating_hours'] ?: 'Jam layanan administrasi belum dikonfirmasi.' }}</p>
                        <a class="small" href="{{ route('public.schedule') }}">Jadwal les Jumat–Minggu</a>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon blue flex-shrink-0">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">Surat Elektronik (Email):</h6>
                        <a class="small" href="mailto:{{ $institution['institution_email'] }}">{{ $institution['institution_email'] }}</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feedback Form Column -->
        <div class="col-lg-7">
            <div class="bimba-card p-4 p-md-5">
                <span class="badge-bimba-blue mb-2 d-inline-block">FORMULIR ONLINE</span>
                <h4 class="fw-bold mb-1" style="color: var(--bb-text-primary);">Kritik, Saran & Masukan</h4>
                <p class="small text-secondary mb-4">Setiap saran Anda sangat berarti bagi pengembangan kualitas kurikulum dan pelayanan bimbingan belajar kami.</p>

                <form action="{{ route('public.feedback.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ Auth::check() ? Auth::user()->name : old('name') }}" required placeholder="Nama Anda">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori Masukan <span class="text-danger">*</span></label>
                            <select class="form-select @error('category') is-invalid @enderror" name="category" required>
                                <option value="Saran" {{ old('category') === 'Saran' ? 'selected' : '' }}>Saran Peningkatan Mutu</option>
                                <option value="Kritik" {{ old('category') === 'Kritik' ? 'selected' : '' }}>Kritik Konstruktif</option>
                                <option value="Pertanyaan Layanan" {{ old('category') === 'Pertanyaan Layanan' ? 'selected' : '' }}>Pertanyaan Layanan</option>
                                <option value="Apresiasi" {{ old('category') === 'Apresiasi' ? 'selected' : '' }}>Apresiasi / Testimoni</option>
                            </select>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" name="email" value="{{ Auth::check() ? Auth::user()->email : old('email') }}" placeholder="nama@email.com">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text" class="form-control" name="phone" value="{{ Auth::check() ? Auth::user()->phone : old('phone') }}" placeholder="081234567890">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Subjek / Topik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" name="subject" value="{{ old('subject') }}" required placeholder="Contoh: Usulan Jadwal Tambahan Hari Sabtu">
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Uraian Masukan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror" name="message" rows="4" required placeholder="Tuliskan saran atau masukan Anda dengan lengkap dan santun...">{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-bimba-primary py-2 px-4 shadow-sm">
                                <i class="bi bi-send-fill"></i> Kirim Masukan Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
