@extends('layouts.admin')

@section('title', 'Kelompok Belajar')
@section('page_title', 'Kelola Kelompok Belajar (Rombel)')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Daftar Kelompok Belajar</h5>
        <a href="{{ route('admin.classes.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kelompok Belajar
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Nama Kelompok</th>
                    <th>Program</th>
                    <th>Tutor Wali</th>
                    <th>Ruangan</th>
                    <th>Tahun Ajaran</th>
                    <th>Kapasitas Siswa</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $c)
                    <tr>
                        <td class="ps-4 fw-bold text-dark">{{ $c->name }}</td>
                        <td>{{ $c->program->name ?? '-' }}</td>
                        <td>{{ $c->tutor->user->name ?? 'Belum Ditunjuk' }}</td>
                        <td>{{ $c->room_name ?? 'Ruang Belajar' }}</td>
                        <td>{{ $c->academic_year }}</td>
                        <td>
                            <span class="badge bg-light text-primary border">
                                {{ $c->students->count() }} / {{ $c->max_students }} Siswa
                            </span>
                        </td>
                        <td>
                            @if($c->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.classes.edit', $c->id) }}" class="btn btn-light border" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.classes.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelompok belajar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada kelompok belajar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
