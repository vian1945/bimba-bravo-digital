@extends('layouts.tutor')

@section('title', 'Milestone Progres Belajar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-graph-up-arrow text-success me-2"></i>Milestone Perkembangan Siswa</h3>
        <p class="text-muted mb-0">Catat dan pantau capaian kompetensi membaca, menulis, berhitung, dan motorik anak.</p>
    </div>
    <div>
        <a href="{{ route('tutor.progress.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> Catat Milestone Baru
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Siswa</th>
                        <th>Kategori</th>
                        <th>Milestone / Kompetensi</th>
                        <th style="width: 200px;">Progres (%)</th>
                        <th>Status</th>
                        <th>Catatan Perkembangan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($progressList as $prog)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">{{ $prog->student->full_name ?? '-' }}</div>
                            <small class="text-muted">{{ $prog->student->program->name ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $prog->category }}</span>
                        </td>
                        <td>
                            <span class="fw-bold text-dark">{{ $prog->milestone_name }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 6px;">
                                    <div class="progress-bar {{ $prog->status === 'tercapai' ? 'bg-success' : 'bg-primary' }}" role="progressbar" style="width: {{ $prog->percentage }}%"></div>
                                </div>
                                <span class="small fw-semibold text-muted">{{ $prog->percentage }}%</span>
                            </div>
                        </td>
                        <td>
                            @if($prog->status === 'tercapai')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i> Tercapai</span>
                            @elseif($prog->status === 'proses')
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1"><i class="bi bi-hourglass-split me-1"></i> Proses</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1">Belum</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-secondary">{{ $prog->notes ?? '-' }}</small>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('tutor.progress.edit', $prog->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Progres">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-flag text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada milestone progres</h6>
                            <p class="text-muted small mb-3">Catat kemampuan baru yang berhasil dikuasai oleh anak binaan Anda.</p>
                            <a href="{{ route('tutor.progress.create') }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-plus me-1"></i> Catat Milestone Baru
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($progressList->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $progressList->links() }}
    </div>
    @endif
</div>
@endsection
