@extends('layouts.admin')

@section('title', 'Pengaturan Sistem & Profil Lembaga')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-gear-fill text-primary me-2"></i>Pengaturan Sistem & Lembaga</h3>
        <p class="text-muted mb-0">Atur profil resmi BIMBA BRAVO, nomor kontak WhatsApp, alamat, rekening, dan konfigurasi sistem.</p>
    </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf

    <div class="row g-4">
        <!-- Profil Lembaga -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-building text-primary me-2"></i>Identitas Resmi Lembaga</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lembaga</label>
                        <input type="text" name="institution_name" class="form-control" 
                               value="{{ old('institution_name', $settings['institution_name'] ?? config('bimba.profile.institution_name')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tagline / Slogan</label>
                        <input type="text" name="institution_tagline" class="form-control" 
                               value="{{ old('institution_tagline', $settings['institution_tagline'] ?? config('bimba.profile.institution_tagline')) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap Kantor / Sentra Bimbel</label>
                        <textarea name="institution_address" rows="3" class="form-control">{{ old('institution_address', $settings['institution_address'] ?? config('bimba.profile.institution_address')) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jam Operasional</label>
                        <input type="text" name="operating_hours" class="form-control" 
                               value="{{ old('operating_hours', $settings['operating_hours'] ?? config('bimba.profile.operating_hours')) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Kontak & Media Sosial -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-telephone text-success me-2"></i>Kontak & Saluran Komunikasi</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor WhatsApp Resmi (Layanan CS / Ortu)</label>
                        <input type="text" name="institution_whatsapp" class="form-control" 
                               value="{{ old('institution_whatsapp', $settings['institution_whatsapp'] ?? config('bimba.profile.institution_whatsapp')) }}" placeholder="Contoh: 081234567890">
                        <small class="text-muted">Nomor ini akan terhubung otomatis dengan tombol Chat WA di seluruh halaman publik.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon Kantor</label>
                        <input type="text" name="institution_phone" class="form-control" 
                               value="{{ old('institution_phone', $settings['institution_phone'] ?? config('bimba.profile.institution_phone')) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email Resmi</label>
                        <input type="email" name="institution_email" class="form-control" 
                               value="{{ old('institution_email', $settings['institution_email'] ?? config('bimba.profile.institution_email')) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Instagram Lembaga</label>
                        <input type="text" name="social_instagram" class="form-control" 
                               value="{{ old('social_instagram', $settings['social_instagram'] ?? config('bimba.profile.social_instagram')) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Profil dan Media Sosial Lainnya</h5>

                    @foreach(['social_tiktok' => 'TikTok', 'social_facebook' => 'Facebook', 'about_short' => 'Profil Singkat', 'history' => 'Sejarah Singkat', 'vision' => 'Visi', 'mission' => 'Misi', 'owner_name' => 'Nama Pemilik', 'owner_bio' => 'Profil Pemilik', 'owner_greeting' => 'Sambutan Pemilik', 'tutor_names' => 'Nama Tutor (satu nama per baris)'] as $key => $label)
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="{{ $key }}">{{ $label }}</label>
                            <textarea id="{{ $key }}" name="{{ $key }}" class="form-control" rows="2">{{ old($key, $settings[$key] ?? config('bimba.profile.'.$key)) }}</textarea>
                        </div>
                    @endforeach
        </div></div></div>

        <!-- Rekening & Pembayaran Manual Fallback -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-credit-card text-warning me-2"></i>Informasi Rekening Perbankan</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Bank</label>
                        <input type="text" name="bank_name" class="form-control" 
                               value="{{ old('bank_name', $settings['bank_name'] ?? config('bimba.profile.bank_name')) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Rekening</label>
                        <input type="text" name="bank_account_number" class="form-control" 
                               value="{{ old('bank_account_number', $settings['bank_account_number'] ?? config('bimba.profile.bank_account_number')) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Atas Nama Pemilik Rekening</label>
                        <input type="text" name="bank_account_holder" class="form-control" 
                               value="{{ old('bank_account_holder', $settings['bank_account_holder'] ?? config('bimba.profile.bank_account_holder')) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Banner Pengumuman -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-megaphone text-danger me-2"></i>Pengumuman Berjalan di Website</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teks Pengumuman Utama (Halaman Depan)</label>
                        <textarea name="announcement_text" rows="4" class="form-control" 
                                  placeholder="Tuliskan promo pendaftaran, libur semester, atau agenda penting...">{{ old('announcement_text', $settings['announcement_text'] ?? config('bimba.profile.announcement_text')) }}</textarea>
                    </div>
                    <input type="hidden" name="announcement_active" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="announcement_active" id="announcement_active" value="1" 
                               {{ ($settings['announcement_active'] ?? '1') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="announcement_active">
                            Aktifkan Banner Pengumuman di Web
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 text-end mb-4">
            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm">
                <i class="bi bi-check2-circle me-1"></i> Simpan Seluruh Pengaturan
            </button>
        </div>
    </div>
</form>
@endsection
