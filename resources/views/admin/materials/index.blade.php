@extends('layouts.admin')

@section('title', 'Materi Pembelajaran')
@section('page_title', 'Kelola Materi & Modul Pembelajaran')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Katalog Materi Pembelajaran</h5>
        <a href="{{ route('admin.materials.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Materi Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Judul Materi</th>
                    <th>Program</th>
                    <th>Mata Pelajaran</th>
                    <th>Kategori</th>
                    <th>Tutor Pengunggah</th>
                    <th>Berkas / Tautan</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $mat)
                    <tr>
                        <td class="ps-4">
                            <strong class="text-dark">{{ $mat->title }}</strong>
                            <div class="text-muted small">{{ Str::limit($mat->description, 50) }}</div>
                        </td>
                        <td>{{ $mat->program->name ?? '-' }}</td>
                        <td>{{ $mat->subject }}</td>
                        <td>{!! $mat->category_badge !!}</td>
                        <td>{{ $mat->tutor->user->name ?? '-' }}</td>
                        <td>
                            @if($mat->external_link)
                                <a href="{{ $mat->external_link }}" target="_blank" class="btn btn-sm btn-light border py-0 px-2 text-primary">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Tautan
                                </a>
                            @elseif($mat->file_path)
                                <a href="{{ str_starts_with($mat->file_path, 'modul-') ? route('materials.download', $mat) : asset($mat->file_path) }}" target="_blank" class="btn btn-sm btn-light border py-0 px-2 text-success">
                                    <i class="bi bi-download me-1"></i> Unduh File
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($mat->is_published)
                                <span class="badge bg-success">Tayang</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.materials.destroy', $mat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus materi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada materi pembelajaran yang diunggah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        {{ $materials->links() }}
    </div>
</div>
@endsection
