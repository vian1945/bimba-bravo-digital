@extends('layouts.admin')

@section('title', 'Sertifikat & Piagam Penghargaan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-award text-warning me-2"></i>Sertifikat & Piagam Penghargaan</h3>
        <p class="text-muted mb-0">Kelola sertifikat kelulusan modul dan piagam prestasi siswa BIMBA BRAVO Digital.</p>
    </div>
    <div>
        <a href="{{ route('admin.certificates.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> Terbitkan Penghargaan Baru
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Dokumen</th>
                        <th>Siswa</th>
                        <th>Jenis</th>
                        <th>Judul Penghargaan</th>
                        <th>Tanggal Terbit</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($certificates as $cert)
                    <tr>
                        <td class="ps-4 fw-mono small fw-semibold text-primary">
                            {{ $cert->certificate_number }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $cert->student->full_name ?? '-' }}</div>
                            <small class="text-muted">{{ $cert->student->program->name ?? '-' }}</small>
                        </td>
                        <td>
                            @if($cert->type === 'sertifikat')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Sertifikat</span>
                            @else
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Piagam Prestasi</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $cert->title }}</span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $cert->issue_date ? \Carbon\Carbon::parse($cert->issue_date)->format('d M Y') : '-' }}</small>
                        </td>
                        <td>
                            @if($cert->is_published)
                                <span class="badge bg-success-subtle text-success">Publik</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('admin.certificates.show', $cert->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat Desain">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                                <form action="{{ route('admin.certificates.destroy', $cert->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dokumen penghargaan ini?')">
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
                            <i class="bi bi-award text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada sertifikat atau piagam</h6>
                            <p class="text-muted small mb-3">Terbitkan piagam apresiasi pertama untuk menyemangati ananda.</p>
                            <a href="{{ route('admin.certificates.create') }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-plus me-1"></i> Terbitkan Penghargaan
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($certificates->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $certificates->links() }}
    </div>
    @endif
</div>
@endsection
