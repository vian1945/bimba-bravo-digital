@extends('layouts.admin')

@section('title', 'Data Tutor')
@section('page_title', 'Kelola Data Tutor & Pengajar')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Daftar Tenaga Pendidik / Tutor</h5>
        <a href="{{ route('admin.tutors.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Tutor Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Tutor</th>
                    <th>NIP</th>
                    <th>Bidang Pengajaran</th>
                    <th>Pendidikan</th>
                    <th>Status Aktif</th>
                    <th>Publikasi Web</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tutors as $tut)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $tut->photo_url ?: 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=150&q=80' }}" class="rounded-circle border" style="width: 44px; height: 44px; object-fit: cover;">
                                <div>
                                    <div class="fw-bold text-dark">{{ $tut->user->name }}</div>
                                    <small class="text-muted">{{ $tut->user->email }} ({{ $tut->user->phone ?? '-' }})</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold font-monospace">{{ $tut->nip }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $tut->specializations }}</span></td>
                        <td>{{ $tut->education }}</td>
                        <td>
                            @if($tut->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            @if($tut->is_published)
                                <span class="badge bg-info text-dark">Tayang Publik</span>
                            @else
                                <span class="badge bg-light text-muted border">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.tutors.edit', $tut->id) }}" class="btn btn-light border" title="Edit Tutor">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.tutors.destroy', $tut->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tutor ini beserta akun loginnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus Tutor">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data tutor.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
