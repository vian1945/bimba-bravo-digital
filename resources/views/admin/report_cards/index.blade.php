@extends('layouts.admin')

@section('title', 'Kelola E-Rapor Siswa')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-medical text-primary me-2"></i>E-Rapor Perkembangan Siswa</h3>
        <p class="text-muted mb-0">Terbitkan dan pantau laporan capaian hasil belajar siswa BIMBA BRAVO secara berkala.</p>
    </div>
    <div>
        <a href="{{ route('admin.report-cards.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> Terbitkan E-Rapor Baru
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
                        <th>Program</th>
                        <th>Periode Akademik</th>
                        <th>Judul Rapor</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportCards as $report)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-primary-subtle text-primary fw-bold">
                                    {{ substr($report->student->full_name ?? 'S', 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $report->student->full_name ?? '-' }}</div>
                                    <small class="text-muted">{{ $report->student->registration_number ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $report->student->program->name ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="fw-medium text-secondary">{{ $report->academic_period }}</span>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $report->title }}</span>
                        </td>
                        <td>
                            @if($report->status === 'published')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    <i class="bi bi-check-circle-fill me-1"></i> Diterbitkan
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                    <i class="bi bi-clock-history me-1"></i> Draft
                                </span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $report->published_at ? $report->published_at->format('d M Y') : '-' }}</small>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('admin.report-cards.show', $report->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat E-Rapor">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                                <form action="{{ route('admin.report-cards.destroy', $report->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus E-Rapor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-file-earmark-medical text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada dokumen E-Rapor</h6>
                            <p class="text-muted small mb-3">Klik tombol di atas untuk menerbitkan E-Rapor pertama bagi siswa.</p>
                            <a href="{{ route('admin.report-cards.create') }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-plus me-1"></i> Buat E-Rapor Baru
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($reportCards->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $reportCards->links() }}
    </div>
    @endif
</div>
@endsection
