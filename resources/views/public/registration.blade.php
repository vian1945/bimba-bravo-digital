@extends('layouts.public')

@section('title', 'Pendaftaran Siswa Baru - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container text-center">
        <span class="badge-bimba-orange mb-2 d-inline-block">PENERIMAAN SISWA BARU</span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Formulir Pendaftaran Siswa Baru</h1>
        <p class="text-secondary max-w-lg mx-auto mb-0" style="max-width: 650px;">
            Lengkapi data orang tua dan calon siswa di bawah ini. Sistem akan menerbitkan nomor registrasi resmi secara otomatis setelah data dikirim.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <form action="{{ route('public.registration.store') }}" method="POST" id="regForm" onsubmit="handleFormSubmit()">
                @csrf

                <!-- Section 1: Data Orang Tua / Wali -->
                <div class="bimba-card p-4 p-md-5 mb-4">
                    <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; background-color: var(--bb-light-orange); color: var(--bb-orange); font-size: 1.1rem;">
                            1
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--bb-text-primary);">Data Orang Tua / Wali</h4>
                            <small class="text-muted">Informasi data diri orang tua dan kontak resmi</small>
                        </div>
                    </div>

                    @if(Auth::check())
                        <div class="alert alert-info py-2 px-3 small rounded-3 mb-4 border-0 d-flex align-items-center gap-2" style="background-color: var(--bb-light-blue); color: var(--bb-dark-blue);">
                            <i class="bi bi-person-check-fill fs-5"></i>
                            <div>
                                Formulir ini terhubung langsung dengan akun Anda: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }}).
                            </div>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="parent_name" class="form-label">Nama Lengkap Orang Tua / Wali <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('parent_name') is-invalid @enderror" id="parent_name" name="parent_name" value="{{ old('parent_name', Auth::check() ? Auth::user()->name : '') }}" required placeholder="Contoh: Hendra Wijaya">
                            @error('parent_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="parent_phone" class="form-label">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-whatsapp text-success"></i></span>
                                <input type="text" class="form-control @error('parent_phone') is-invalid @enderror" id="parent_phone" name="parent_phone" value="{{ old('parent_phone', Auth::check() ? Auth::user()->phone : '') }}" required placeholder="Contoh: 081234567890">
                            </div>
                            @error('parent_phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="parent_email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" class="form-control @error('parent_email') is-invalid @enderror" id="parent_email" name="parent_email" value="{{ old('parent_email', Auth::check() ? Auth::user()->email : '') }}" required {{ Auth::check() ? 'readonly' : '' }} placeholder="Contoh: orangtua@email.com">
                            </div>
                            <small class="text-muted" style="font-size: 0.78rem;">Alamat email terdaftar pada akun Anda</small>
                            @error('parent_email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="parent_occupation" class="form-label">Pekerjaan</label>
                            <input type="text" class="form-control" id="parent_occupation" name="parent_occupation" value="{{ old('parent_occupation', Auth::check() ? (Auth::user()->parentProfile->occupation ?? '') : '') }}" placeholder="Contoh: Karyawan Swasta / Wiraswasta">
                        </div>

                        <div class="col-12">
                            <label for="parent_address" class="form-label">Alamat Domisili <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('parent_address') is-invalid @enderror" id="parent_address" name="parent_address" rows="2" required placeholder="Tuliskan alamat lengkap tempat tinggal...">{{ old('parent_address', Auth::check() ? (Auth::user()->parentProfile->address ?? '') : '') }}</textarea>
                            @error('parent_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Data Calon Siswa & Pilihan Program -->
                <div class="bimba-card p-4 p-md-5 mb-4">
                    <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; background-color: var(--bb-light-blue); color: var(--bb-blue); font-size: 1.1rem;">
                            2
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--bb-text-primary);">Data Calon Siswa & Pilihan Program</h4>
                            <small class="text-muted">Biodata anak yang akan didaftarkan</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 mb-2">
                            <label for="program_id" class="form-label fw-bold" style="color: var(--bb-text-primary);">Pilih Program Bimbingan Belajar <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg @error('program_id') is-invalid @enderror" id="program_id" name="program_id" required style="border-color: var(--bb-blue);">
                                <option value="">-- Pilih Program Bimbingan Belajar --</option>
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" data-fee="{{ $prog->monthly_fee }}" data-reg="{{ $prog->registration_fee }}" data-cat="{{ $prog->category }}" {{ (old('program_id') == $prog->id || $selectedProgramId == $prog->id) ? 'selected' : '' }}>
                                        {{ $prog->name }} ({{ $prog->level_name }}) — SPP: Rp {{ number_format($prog->monthly_fee, 0, ',', '.') }}/bln
                                    </option>
                                @endforeach
                            </select>
                            @error('program_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-8">
                            <label for="full_name" class="form-label">Nama Lengkap Anak <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name') }}" required placeholder="Contoh: Aira Salsabila Wijaya">
                            @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="nickname" class="form-label">Nama Panggilan</label>
                            <input type="text" class="form-control" id="nickname" name="nickname" value="{{ old('nickname') }}" placeholder="Contoh: Aira">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                            <div class="d-flex gap-4 pt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_l" value="L" {{ old('gender') === 'L' ? 'checked' : '' }} required>
                                    <label class="form-check-label fw-medium" for="gender_l">Laki-laki</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_p" value="P" {{ old('gender') === 'P' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium" for="gender_p">Perempuan</label>
                                </div>
                            </div>
                            @error('gender')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="birth_place" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" id="birth_place" name="birth_place" value="{{ old('birth_place') }}" placeholder="Contoh: Jakarta">
                        </div>

                        <div class="col-md-4">
                            <label for="birth_date" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required>
                            @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="school_origin" class="form-label">Asal Sekolah / TK</label>
                            <input type="text" class="form-control" id="school_origin" name="school_origin" value="{{ old('school_origin') }}" placeholder="Contoh: TK Aisyiyah 12 / SDN 03">
                        </div>

                        <div class="col-md-6">
                            <label for="school_grade" class="form-label">Tingkat Kelas Saat Ini</label>
                            <input type="text" class="form-control" id="school_grade" name="school_grade" value="{{ old('school_grade') }}" placeholder="Contoh: TK B / Kelas 2 SD">
                        </div>

                        <div class="col-md-6">
                            <label for="learning_mode" class="form-label">Pilihan Mode Bimbingan <span class="text-danger">*</span></label>
                            <select class="form-select @error('learning_mode') is-invalid @enderror" id="learning_mode" name="learning_mode" required>
                                <option value="offline" {{ old('learning_mode') === 'offline' ? 'selected' : '' }}>Tatap Muka di Bimbel (Offline)</option>
                                <option value="online" {{ old('learning_mode') === 'online' ? 'selected' : '' }}>Kelas Interaktif (Online Zoom)</option>
                            </select>
                            @error('learning_mode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="notes" class="form-label">Catatan Khusus Perkembangan Anak (Opsional)</label>
                            <input type="text" class="form-control" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Misal: Sudah kenal huruf vokal, pemalu, dll">
                        </div>
                    </div>
                </div>

                <!-- Tombol Review & Submit Modal -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <a href="{{ route('public.programs') }}" class="btn btn-bimba-outline-blue">
                        <i class="bi bi-arrow-left"></i> Kembali ke Program
                    </a>

                    <button type="button" class="btn btn-bimba-primary btn-lg px-4" onclick="showSummaryModal()">
                        <i class="bi bi-eye"></i> Periksa Ringkasan & Kirim Pendaftaran
                    </button>
                </div>

                <!-- Modal Ringkasan Pendaftaran (Figma Match) -->
                <div class="modal fade" id="summaryModal" tabindex="-1" aria-labelledby="summaryModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                            <div class="modal-header text-white" style="background-color: var(--bb-dark-blue);">
                                <h5 class="modal-title fw-bold" id="summaryModalLabel"><i class="bi bi-file-earmark-check me-2" style="color: var(--bb-yellow);"></i> Konfirmasi Data Pendaftaran</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="p-3 rounded-3 mb-3 small" style="background-color: var(--bb-light-orange); border: 1px solid rgba(255, 138, 0, 0.3); color: var(--bb-text-primary);">
                                    <i class="bi bi-info-circle-fill me-1" style="color: var(--bb-orange);"></i> Mohon pastikan data kontak orang tua dan calon siswa sudah sesuai sebelum formulir dikirimkan.
                                </div>

                                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                                    <li class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Nama Orang Tua:</span>
                                        <strong id="sumParentName" style="color: var(--bb-text-primary);">-</strong>
                                    </li>
                                    <li class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">No. WhatsApp:</span>
                                        <strong id="sumParentPhone" style="color: var(--bb-text-primary);">-</strong>
                                    </li>
                                    <li class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Email Orang Tua:</span>
                                        <span id="sumParentEmail" style="color: var(--bb-text-primary);">-</span>
                                    </li>
                                    <li class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Nama Calon Siswa:</span>
                                        <strong id="sumStudentName" style="color: var(--bb-blue);">-</strong>
                                    </li>
                                    <li class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Tanggal Lahir:</span>
                                        <span id="sumStudentBirth" style="color: var(--bb-text-primary);">-</span>
                                    </li>
                                    <li class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Program Pilihan:</span>
                                        <strong id="sumProgramName" class="text-end" style="max-width: 200px; color: var(--bb-text-primary);">-</strong>
                                    </li>
                                    <li class="d-flex justify-content-between">
                                        <span class="text-muted">Mode Belajar:</span>
                                        <span id="sumMode" class="badge-bimba-blue">-</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Ubah Data</button>
                                <button type="submit" class="btn btn-bimba-primary btn-sm px-4" id="submitFormBtn">
                                    <i class="bi bi-check-lg"></i> Ya, Kirim Pendaftaran
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showSummaryModal() {
        const pName = document.getElementById('parent_name').value.trim();
        const pPhone = document.getElementById('parent_phone').value.trim();
        const pEmail = document.getElementById('parent_email').value.trim();
        const sName = document.getElementById('full_name').value.trim();
        const sBirth = document.getElementById('birth_date').value;
        const progSelect = document.getElementById('program_id');
        const progText = progSelect.options[progSelect.selectedIndex]?.text || '-';
        const mode = document.getElementById('learning_mode').value === 'offline' ? 'Tatap Muka (Offline)' : 'Kelas Online';

        if (!pName || !pPhone || !pEmail || !sName || !sBirth || !progSelect.value) {
            alert('Mohon lengkapi seluruh kolom bertanda bintang (*) sebelum melanjutkan.');
            return;
        }

        document.getElementById('sumParentName').innerText = pName;
        document.getElementById('sumParentPhone').innerText = pPhone;
        document.getElementById('sumParentEmail').innerText = pEmail;
        document.getElementById('sumStudentName').innerText = sName;
        document.getElementById('sumStudentBirth').innerText = sBirth;
        document.getElementById('sumProgramName').innerText = progText;
        document.getElementById('sumMode').innerText = mode;

        const modal = new bootstrap.Modal(document.getElementById('summaryModal'));
        modal.show();
    }

    function handleFormSubmit() {
        const btn = document.getElementById('submitFormBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengirimkan Data...';
    }
</script>
@endsection
