@extends('layouts.admin')

@section('title', 'Progres Belajar')
@section('page_title', 'Milestone & Capaian Belajar Siswa')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Capaian Kompetensi & Progres Belajar</h5>
        <a href="{{ route('admin.progress.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Tambah Milestone
        </a>
    </div>

    <div class="p-3 bg-light border-bottom">
        <form action="{{ route('admin.progress.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <select name="student_id" class="form-select form-select-sm">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($students as $st)
                        <option value="{{ $st->id }}" {{ request('student_id') == $st->id ? 'selected' : '' }}>{{ $st->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status Capaian --</option>
                    <option value="tercapai" {{ request('status') === 'tercapai' ? 'selected' : '' }}>Tercapai (Mastered)</option>
                    <option value="proses" {{ request('status') === 'proses' ? 'selected' : '' }}>Dalam Proses</option>
                    <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Dimulai</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark btn-sm w-100">Filter Progres</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Nama Siswa</th>
                    <th>Kategori</th>
                    <th>Milestone / Target Capaian</th>
                    <th>Persentase</th>
                    <th>Status</th>
                    <th>Catatan Perkembangan</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($progressList as $pr)
                    <tr>
                        <td class="ps-4">
                            <strong class="text-dark">{{ $pr->student->full_name ?? '-' }}</strong>
                            <div class="text-muted small">{{ $pr->student->program->name ?? '' }}</div>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $pr->category }}</span></td>
                        <td><strong class="text-dark">{{ $pr->milestone_name }}</strong></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 6px; width: 80px;">
                                    <div class="progress-bar bg-success" style="width: {{ $pr->percentage }}%;"></div>
                                </div>
                                <span class="fw-bold">{{ $pr->percentage }}%</span>
                            </div>
                        </td>
                        <td>{!! $pr->status_badge !!}</td>
                        <td><small class="text-secondary">{{ $pr->notes ?: '-' }}</small></td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.progress.edit', $pr->id) }}" class="btn btn-light border" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.progress.destroy', $pr->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus milestone ini?')">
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
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada milestone progres belajar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        {{ $progressList->links() }}
    </div>
</div>
@endsection
