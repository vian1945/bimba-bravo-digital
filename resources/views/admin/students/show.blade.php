@extends('layouts.admin')

@section('title', 'Profil Siswa - ' . $student->full_name)
@section('page_title', 'Detail Profil Siswa')

@section('content')
<!-- Header Banner -->
<div class="admin-card p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow" style="width: 64px; height: 64px; font-size: 1.5rem; font-weight: 800;">
                @if($student->private_photo)
                    <img src="{{ route('admin.students.photo', $student) }}" alt="Foto siswa" class="rounded-circle" style="width:64px;height:64px;object-fit:cover">
                @else
                    {{ substr($student->full_name, 0, 1) }}
                @endif
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="fw-bold text-dark mb-0">{{ $student->full_name }}</h4>
                    {!! $student->status_badge !!}
                </div>
                <div class="small text-secondary">
                    <span>No. Reg: <strong>{{ $student->registration_number }}</strong></span>
                    <span class="mx-2">|</span>
                    <span>NIS: <strong>{{ $student->student_nis ?? 'Belum Ada' }}</strong></span>
                    <span class="mx-2">|</span>
                    <span class="text-primary fw-semibold">{{ $student->program->name ?? '-' }}</span>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            @if($student->status === 'pending')
                <form action="{{ route('admin.students.approve', $student->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success fw-bold shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Setujui & Aktifkan Siswa
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i> Edit Data
            </a>
            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">
                Daftar Siswa
            </a>
        </div>
    </div>
</div>

<!-- Nav Tabs for Student Modules -->
<ul class="nav nav-pills mb-4 gap-2" id="studentTab" role="tablist">
    <li class="nav-item">
        <button class="nav-link active rounded-pill px-3 py-2 fw-semibold" id="bio-tab" data-bs-toggle="tab" data-bs-target="#tabBio">
            <i class="bi bi-person me-1"></i> Biodata Lengkap
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="att-tab" data-bs-toggle="tab" data-bs-target="#tabAtt">
            <i class="bi bi-calendar-check me-1"></i> Riwayat Absensi ({{ $student->attendances->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="grade-tab" data-bs-toggle="tab" data-bs-target="#tabGrade">
            <i class="bi bi-award me-1"></i> Nilai & Evaluasi ({{ $student->grades->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="prog-tab" data-bs-toggle="tab" data-bs-target="#tabProg">
            <i class="bi bi-graph-up-arrow me-1"></i> Capaian Progres ({{ $student->progressRecords->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="report-tab" data-bs-toggle="tab" data-bs-target="#tabReport">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> E-Rapor ({{ $student->reportCards->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="cert-tab" data-bs-toggle="tab" data-bs-target="#tabCert">
            <i class="bi bi-patch-check me-1"></i> Piagam & Sertifikat ({{ $student->certificates->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="inv-tab" data-bs-toggle="tab" data-bs-target="#tabInv">
            <i class="bi bi-receipt me-1"></i> Riwayat Tagihan ({{ $student->invoices->count() }})
        </button>
    </li>
</ul>

<div class="tab-content" id="studentTabContent">
    <!-- Tab 1: Biodata -->
    <div class="tab-pane fade show active" id="tabBio">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="admin-card p-4 h-100">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Informasi Calon / Siswa</h6>
                    <table class="table table-borderless small mb-0">
                        <tr><td class="text-muted" style="width: 35%;">Nama Lengkap:</td><td class="fw-bold text-dark">{{ $student->full_name }}</td></tr>
                        <tr><td class="text-muted">Nama Panggilan:</td><td>{{ $student->nickname ?: '-' }}</td></tr>
                        <tr><td class="text-muted">Jenis Kelamin:</td><td>{{ $student->gender_label }}</td></tr>
                        <tr><td class="text-muted">Tempat, Tgl Lahir:</td><td>{{ $student->birth_place ?? '-' }}, {{ $student->birth_date ? $student->birth_date->format('d M Y') : '-' }} ({{ $student->age }} tahun)</td></tr>
                        <tr><td class="text-muted">Asal Sekolah:</td><td>{{ $student->school_origin ?: '-' }}</td></tr>
                        <tr><td class="text-muted">Tingkat Kelas:</td><td>{{ $student->school_grade ?: '-' }}</td></tr>
                        <tr><td class="text-muted">Mode Belajar:</td><td><span class="badge bg-light text-dark border">{{ strtoupper($student->learning_mode) }}</span></td></tr>
                        <tr><td class="text-muted">Kelompok Belajar:</td><td><strong class="text-primary">{{ $student->bimbaClass->name ?? 'Belum Ditetapkan' }}</strong></td></tr>
                        <tr><td class="text-muted">Tanggal Masuk:</td><td>{{ $student->enrolled_at ? $student->enrolled_at->format('d M Y') : 'Menunggu Aktif' }}</td></tr>
                        <tr><td class="text-muted">Catatan:</td><td>{{ $student->notes ?: '-' }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <div class="admin-card p-4 h-100">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Data Orang Tua / Wali Terhubung</h6>
                    <table class="table table-borderless small mb-0">
                        <tr><td class="text-muted" style="width: 35%;">Nama Orang Tua:</td><td class="fw-bold text-dark">{{ $student->parent->name ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Email Akun:</td><td>{{ $student->parent->email ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Nomor WhatsApp:</td><td><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $student->parent->phone ?? '') }}" target="_blank" class="text-success text-decoration-none fw-bold"><i class="bi bi-whatsapp me-1"></i>{{ $student->parent->phone ?? '-' }}</a></td></tr>
                        <tr><td class="text-muted">Pekerjaan:</td><td>{{ $student->parent->parentProfile->occupation ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Alamat Domisili:</td><td>{{ $student->parent->parentProfile->address ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Kontak Darurat:</td><td>{{ $student->parent->parentProfile->emergency_contact ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Riwayat Absensi -->
    <div class="tab-pane fade" id="tabAtt">
        <div class="admin-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jadwal / Materi</th>
                            <th>Tutor</th>
                            <th>Status Kehadiran</th>
                            <th>Catatan</th>
                            <th>Koreksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->attendances as $att)
                            <tr>
                                <td class="fw-bold">{{ $att->date->format('d M Y') }}</td>
                                <td>{{ $att->schedule->subject ?? 'Sesi Belajar' }}</td>
                                <td>{{ $att->tutor->user->name ?? '-' }}</td>
                                <td>{!! $att->status_badge !!}</td>
                                <td>{{ $att->notes ?: '-' }}</td>
                                <td><small class="text-muted">{{ $att->correction_note ?: '-' }}</small></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada catatan absensi untuk siswa ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tab 3: Nilai Siswa -->
    <div class="tab-pane fade" id="tabGrade">
        <div class="admin-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Mata Pelajaran</th>
                            <th>Nama Penilaian / Topik</th>
                            <th>Jenis</th>
                            <th>Skor / Nilai</th>
                            <th>Predikat</th>
                            <th>Catatan Tutor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->grades as $gr)
                            <tr>
                                <td>{{ $gr->assessment_date->format('d M Y') }}</td>
                                <td class="fw-bold text-dark">{{ $gr->subject }}</td>
                                <td>{{ $gr->assessment_name }}</td>
                                <td><span class="badge bg-light text-dark border">{{ strtoupper($gr->assessment_type) }}</span></td>
                                <td class="fw-bold text-primary fs-6">{{ $gr->score }} / {{ $gr->max_score }}</td>
                                <td><span class="badge bg-info text-dark">{{ $gr->score_grade }}</span></td>
                                <td><small class="text-secondary">{{ $gr->notes ?: '-' }}</small></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada catatan nilai evaluasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tab 4: Capaian Progres Belajar -->
    <div class="tab-pane fade" id="tabProg">
        <div class="admin-card p-4">
            <div class="row g-3">
                @forelse($student->progressRecords as $pr)
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-4 border">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-primary-subtle text-primary small">{{ $pr->category }}</span>
                                {!! $pr->status_badge !!}
                            </div>
                            <h6 class="fw-bold text-dark mt-2 mb-2">{{ $pr->milestone_name }}</h6>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ $pr->percentage }}%;"></div>
                            </div>
                            <div class="d-flex justify-content-between small text-muted">
                                <span>Ketercapaian: <strong>{{ $pr->percentage }}%</strong></span>
                                <span>{{ $pr->notes }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4 text-muted">Belum ada milestone progres belajar yang dicatat.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tab 5: E-Rapor -->
    <div class="tab-pane fade" id="tabReport">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark mb-0">Daftar E-Rapor Diterbitkan</h6>
                <a href="{{ route('admin.report-cards.create') }}" class="btn btn-sm btn-primary rounded-pill">Terbitkan E-Rapor Baru</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Periode Akademik</th>
                            <th>Judul Rapor</th>
                            <th>Status Publikasi</th>
                            <th>Tanggal Terbit</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->reportCards as $rc)
                            <tr>
                                <td class="fw-bold text-primary">{{ $rc->academic_period }}</td>
                                <td>{{ $rc->title }}</td>
                                <td><span class="badge bg-success">Diterbitkan</span></td>
                                <td>{{ $rc->published_at ? $rc->published_at->format('d M Y') : '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.report-cards.show', $rc->id) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-printer me-1"></i> Cetak / Lihat Rapor
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada E-Rapor untuk siswa ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tab 6: Piagam & Sertifikat -->
    <div class="tab-pane fade" id="tabCert">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark mb-0">Piagam & Sertifikat Siswa</h6>
                <a href="{{ route('admin.certificates.create') }}" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill">Terbitkan Piagam/Sertifikat</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nomor Dokumen</th>
                            <th>Jenis</th>
                            <th>Judul Piagam / Sertifikat</th>
                            <th>Tanggal Terbit</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->certificates as $cf)
                            <tr>
                                <td class="fw-bold font-monospace">{{ $cf->certificate_number }}</td>
                                <td><span class="badge {{ $cf->type === 'sertifikat' ? 'bg-primary' : 'bg-warning text-dark' }}">{{ strtoupper($cf->type) }}</span></td>
                                <td>{{ $cf->title }}</td>
                                <td>{{ $cf->issue_date->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.certificates.show', $cf->id) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                                        <i class="bi bi-eye me-1"></i> Tinjau & Cetak
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada piagam atau sertifikat diterbitkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tab 7: Tagihan -->
    <div class="tab-pane fade" id="tabInv">
        <div class="admin-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Invoice</th>
                            <th>Peruntukan</th>
                            <th>Nominal</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->invoices as $inv)
                            <tr>
                                <td class="fw-bold font-monospace">{{ $inv->invoice_number }}</td>
                                <td>{{ $inv->title }}</td>
                                <td class="fw-bold text-dark">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                                <td>{{ $inv->due_date->format('d M Y') }}</td>
                                <td>{!! $inv->status_badge !!}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.invoices.show', $inv->id) }}" class="btn btn-sm btn-light border">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada tagihan untuk siswa ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
