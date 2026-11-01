@extends('layouts.tutor')

@section('title', 'Materi Pembelajaran Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-text text-primary me-2"></i>Materi & Modul Pembelajaran</h3>
        <p class="text-muted mb-0">Kelola modul PDF, lembar kerja siswa, video pembelajaran, dan panduan belajar.</p>
    </div>
    <div>
        <a href="{{ route('tutor.materials.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Materi Baru
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Judul Materi</th>
                        <th>Program</th>
                        <th>Mata Pelajaran</th>
                        <th>Kategori</th>
                        <th>File / Tautan</th>
                        <th>Tanggal Unggah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materials as $mat)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">{{ $mat->title }}</div>
                            <small class="text-muted text-truncate d-inline-block" style="max-width: 280px;">{{ $mat->description ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $mat->program->name ?? '-' }}</span>
                        </td>
                        <td class="fw-medium text-dark">{{ $mat->subject }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ ucfirst(str_replace('_', ' ', $mat->category)) }}</span>
                        </td>
                        <td>
                            @if($mat->file_path)
                                <a href="{{ asset($mat->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                                    <i class="bi bi-download me-1"></i> Unduh File
                                </a>
                            @elseif($mat->external_link)
                                <a href="{{ $mat->external_link }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Tautan
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $mat->created_at->format('d M Y') }}</small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-file-earmark-arrow-up text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada materi pembelajaran diunggah</h6>
                            <p class="text-muted small mb-3">Unggah worksheet atau bahan ajar untuk dibagikan kepada siswa dan orang tua.</p>
                            <a href="{{ route('tutor.materials.create') }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-plus me-1"></i> Unggah Materi Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($materials->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $materials->links() }}
    </div>
    @endif
</div>
@endsection
