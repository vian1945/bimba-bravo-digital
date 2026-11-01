@extends('layouts.admin')

@section('title', 'Program Bimbel')
@section('page_title', 'Kelola Program Bimbingan Belajar & Tarif')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0">Daftar Program Bimbingan Belajar</h5>
            <small class="text-secondary">Tarif dan deskripsi di sini langsung terhubung ke halaman publik dan form registrasi.</small>
        </div>
        <a href="{{ route('admin.programs.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Tambah Program Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Nama Program</th>
                    <th>Kategori</th>
                    <th>Tingkatan</th>
                    <th>Biaya Pendaftaran</th>
                    <th>SPP Bulanan</th>
                    <th>Sesi / Minggu</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programs as $p)
                    <tr>
                        <td class="ps-4">
                            <strong class="text-dark">{{ $p->name }}</strong>
                            <div class="text-muted small">{{ Str::limit($p->short_description, 60) }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $p->category === 'calistung' ? 'bg-warning text-dark' : 'bg-primary' }}">
                                {{ strtoupper($p->category) }}
                            </span>
                        </td>
                        <td>{{ $p->level_name }}</td>
                        <td class="fw-bold">Rp {{ number_format($p->registration_fee, 0, ',', '.') }}</td>
                        <td class="fw-bold text-primary fs-6">Rp {{ number_format($p->monthly_fee, 0, ',', '.') }}</td>
                        <td>{{ $p->sessions_per_week }}x ({{ $p->session_duration_minutes }} mnt)</td>
                        <td>
                            @if($p->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.programs.edit', $p->id) }}" class="btn btn-light border" title="Edit Program & Tarif">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.programs.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus program ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data program bimbingan belajar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
