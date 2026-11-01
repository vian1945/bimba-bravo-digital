@extends('layouts.tutor')

@section('title', 'Profil Belajar: ' . $student->full_name)

@section('content')
<div class="mb-4">
    <a href="{{ route('tutor.students.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Siswa
    </a>
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 gap-3">
        <div>
            <h3 class="fw-bold mb-1">{{ $student->full_name }}</h3>
            <p class="text-muted mb-0">NISB: <strong>{{ $student->registration_number }}</strong> &bull; Program: <span class="badge bg-primary-subtle text-primary">{{ $student->program->name ?? '-' }}</span></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tutor.grades.create') }}" class="btn btn-outline-primary rounded-pill btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Input Nilai
            </a>
            <a href="{{ route('tutor.progress.create') }}" class="btn btn-primary rounded-pill btn-sm">
                <i class="bi bi-flag me-1"></i> Catat Milestone Progres
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Identitas & Rekap -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 text-center">
                <div class="avatar-circle bg-primary text-white mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2rem; font-weight: 800;">
                    {{ substr($student->full_name, 0, 1) }}
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $student->full_name }}</h5>
                <p class="text-muted small mb-3">{{ $student->nickname ? 'Nama Panggilan: ' . $student->nickname : '' }}</p>
                
                <div class="border-top pt-3 text-start small">
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Tanggal Lahir:</span>
                        <span class="fw-semibold">{{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d M Y') : '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Jenis Kelamin:</span>
                        <span class="fw-semibold">{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Kelas / Rombel:</span>
                        <span class="fw-semibold">{{ $student->bimbaClass->name ?? 'Reguler' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Orang Tua / Wali:</span>
                        <span class="fw-semibold">{{ $student->parent->name ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Evaluasi & Milestone -->
    <div class="col-lg-8">
        <!-- Milestone Progres -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-star text-warning me-2"></i>Milestone Perkembangan Belajar</h5>
            </div>
            <div class="card-body p-4 pt-2">
                @forelse($student->progressRecords as $prog)
                <div class="mb-3 p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="fw-bold text-dark mb-0">{{ $prog->milestone_name }}</h6>
                        @if($prog->status === 'tercapai')
                            <span class="badge bg-success-subtle text-success">Tercapai</span>
                        @elseif($prog->status === 'proses')
                            <span class="badge bg-warning-subtle text-dark">Dalam Proses ({{ $prog->percentage }}%)</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Belum Mulai</span>
                        @endif
                    </div>
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar {{ $prog->status === 'tercapai' ? 'bg-success' : 'bg-warning' }}" role="progressbar" style="width: {{ $prog->percentage }}%"></div>
                    </div>
                    @if($prog->notes)
                        <small class="text-muted d-block fst-italic">"{{ $prog->notes }}"</small>
                    @endif
                </div>
                @empty
                <p class="text-muted small mb-0 py-3 text-center">Belum ada milestone perkembangan yang dicatat.</p>
                @endforelse
            </div>
        </div>

        <!-- Rekap Nilai yang Diisi Tutor -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-journal-check text-primary me-2"></i>Catatan Nilai Evaluasi</h5>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Mata Pelajaran</th>
                                <th>Bentuk Evaluasi</th>
                                <th>Nilai</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($student->grades as $g)
                            <tr>
                                <td class="small text-muted">{{ \Carbon\Carbon::parse($g->assessment_date)->format('d/m/Y') }}</td>
                                <td class="fw-semibold">{{ $g->subject }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $g->assessment_name }}</span></td>
                                <td class="fw-bold text-primary">{{ $g->score }} / {{ $g->max_score }}</td>
                                <td class="small text-muted">{{ $g->notes ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted small">Belum ada nilai evaluasi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
