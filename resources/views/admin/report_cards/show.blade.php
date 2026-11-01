@extends('layouts.admin')

@section('title', 'Detail E-Rapor: ' . ($student->full_name ?? 'Siswa'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 d-print-none">
    <div>
        <a href="{{ route('admin.report-cards.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar E-Rapor
        </a>
        <h3 class="fw-bold mt-2 mb-1">E-Rapor Hasil Belajar Siswa</h3>
        <p class="text-muted mb-0">Dokumen resmi evaluasi berkala bimbingan belajar BIMBA BRAVO Digital.</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-primary rounded-pill px-3 shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
        </button>
        <form action="{{ route('admin.report-cards.destroy', $reportCard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus E-Rapor ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger rounded-pill px-3 shadow-sm">
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden p-4 p-md-5 bg-white print-area">
    <!-- Header Rapor -->
    <div class="border-bottom pb-4 mb-4 text-center text-md-start">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary text-white rounded-4 d-flex align-items-center justify-content-center fw-extrabold shadow-sm" style="width: 58px; height: 58px; font-size: 1.6rem;">
                    B
                </div>
                <div>
                    <h4 class="fw-bold text-primary mb-0">BIMBA BRAVO DIGITAL</h4>
                    <p class="text-muted small mb-0">Platform Bimbingan Belajar Modern & Terintegrasi</p>
                    <small class="text-secondary">Jl. Pemuda No. 45, Rawamangun, Jakarta Timur | Telp: 0812-3456-7890</small>
                </div>
            </div>
            <div class="text-md-end">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-6 rounded-pill">
                    {{ $reportCard->academic_period }}
                </span>
                <div class="small text-muted mt-1">Status: <strong class="text-success text-uppercase">{{ $reportCard->status }}</strong></div>
            </div>
        </div>
    </div>

    <!-- Identitas Siswa -->
    <div class="row g-3 mb-4 p-3 bg-light rounded-4">
        <div class="col-sm-6 col-md-3">
            <small class="text-muted d-block">Nama Lengkap Siswa</small>
            <strong class="text-dark fs-6">{{ $student->full_name }}</strong>
        </div>
        <div class="col-sm-6 col-md-3">
            <small class="text-muted d-block">Nomor Registrasi (NISB)</small>
            <strong class="text-dark">{{ $student->registration_number }}</strong>
        </div>
        <div class="col-sm-6 col-md-3">
            <small class="text-muted d-block">Program Pembelajaran</small>
            <strong class="text-dark">{{ $student->program->name ?? '-' }}</strong>
        </div>
        <div class="col-sm-6 col-md-3">
            <small class="text-muted d-block">Kelas / Rombel</small>
            <strong class="text-dark">{{ $student->bimbaClass->name ?? 'Reguler' }}</strong>
        </div>
    </div>

    <div class="mb-4">
        <h5 class="fw-bold text-dark border-start border-4 border-primary ps-2 mb-2">{{ $reportCard->title }}</h5>
    </div>

    <!-- Ringkasan Perkembangan -->
    <div class="mb-4">
        <h6 class="fw-bold text-secondary text-uppercase small letter-spacing-1 mb-2">A. Deskripsi Perkembangan & Evaluasi Belajar</h6>
        <div class="p-3 bg-white border rounded-3 text-secondary lh-lg">
            {!! nl2br(e($reportCard->summary)) !!}
        </div>
    </div>

    <!-- Capaian Khusus -->
    @if($reportCard->achievements)
    <div class="mb-4">
        <h6 class="fw-bold text-secondary text-uppercase small letter-spacing-1 mb-2">B. Capaian & Prestasi Khusus Siswa</h6>
        <div class="p-3 bg-light border border-light-subtle rounded-3 text-secondary lh-lg">
            {!! nl2br(e($reportCard->achievements)) !!}
        </div>
    </div>
    @endif

    <!-- Rekap Nilai Evaluasi -->
    <div class="mb-4">
        <h6 class="fw-bold text-secondary text-uppercase small letter-spacing-1 mb-2">C. Rekapitulasi Penilaian Terbaru</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">No</th>
                        <th>Mata Pelajaran</th>
                        <th>Bentuk Evaluasi</th>
                        <th>Nilai Diperoleh</th>
                        <th>Nilai Maks</th>
                        <th>Catatan Tutor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($grades as $index => $g)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-medium">{{ $g->subject }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ ucfirst(str_replace('_', ' ', $g->assessment_type)) }}</span></td>
                        <td class="fw-bold text-primary">{{ $g->score }}</td>
                        <td>{{ $g->max_score }}</td>
                        <td class="small text-muted">{{ $g->notes ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-3 text-muted">Belum ada rincian evaluasi nilai tersimpan untuk siswa ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rekap Kehadiran -->
    <div class="mb-4">
        <h6 class="fw-bold text-secondary text-uppercase small letter-spacing-1 mb-2">D. Rekapitulasi Presensi Kehadiran Siswa</h6>
        @php
            $att = $reportCard->attendance_summary ?? ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];
        @endphp
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 text-center bg-success-subtle border-success-subtle">
                    <div class="display-6 fw-bold text-success">{{ $att['hadir'] ?? 0 }}</div>
                    <div class="small fw-semibold text-success">Hadir</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 text-center bg-info-subtle border-info-subtle">
                    <div class="display-6 fw-bold text-info">{{ $att['izin'] ?? 0 }}</div>
                    <div class="small fw-semibold text-info">Izin</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 text-center bg-warning-subtle border-warning-subtle">
                    <div class="display-6 fw-bold text-warning">{{ $att['sakit'] ?? 0 }}</div>
                    <div class="small fw-semibold text-warning">Sakit</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 text-center bg-danger-subtle border-danger-subtle">
                    <div class="display-6 fw-bold text-danger">{{ $att['alpa'] ?? 0 }}</div>
                    <div class="small fw-semibold text-danger">Alpa</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Catatan Tutor & Tanda Tangan -->
    @if($reportCard->tutor_notes)
    <div class="mb-4">
        <h6 class="fw-bold text-secondary text-uppercase small letter-spacing-1 mb-2">E. Catatan & Pesan Motivasi</h6>
        <div class="p-3 bg-light border border-light-subtle rounded-3 text-secondary fst-italic">
            "{!! nl2br(e($reportCard->tutor_notes)) !!}"
        </div>
    </div>
    @endif

    <div class="row mt-5 pt-4 text-center">
        <div class="col-4">
            <p class="small text-muted mb-5">Mengetahui,<br>Orang Tua / Wali Siswa</p>
            <div class="fw-bold text-dark pt-3 border-top d-inline-block px-4">
                {{ $student->parent->name ?? 'Orang Tua Siswa' }}
            </div>
        </div>
        <div class="col-4">
            <p class="small text-muted mb-5">Tutor Pembimbing,</p>
            <div class="fw-bold text-dark pt-3 border-top d-inline-block px-4">
                {{ $student->bimbaClass->tutor->user->name ?? 'Tutor BIMBA BRAVO' }}
            </div>
        </div>
        <div class="col-4">
            <p class="small text-muted mb-5">Jakarta, {{ $reportCard->published_at ? $reportCard->published_at->format('d F Y') : date('d F Y') }}<br>Kepala BIMBA BRAVO</p>
            <div class="fw-bold text-dark pt-3 border-top d-inline-block px-4">
                Manajemen Akademik
            </div>
        </div>
    </div>
</div>
@endsection
