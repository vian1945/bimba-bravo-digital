@extends('layouts.admin')

@section('title', 'Data Siswa')
@section('page_title', 'Pengelolaan Data Siswa')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <h5 class="fw-bold mb-0">Daftar Siswa Terdaftar</h5>
            <span class="badge bg-primary rounded-pill">{{ $students->total() }} Total</span>
        </div>
        <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa Baru
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="p-3 bg-light border-bottom">
        <form action="{{ route('admin.students.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, No. Reg, atau NIS..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="graduated" {{ request('status') === 'graduated' ? 'selected' : '' }}>Lulus</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="program_id" class="form-select form-select-sm">
                    <option value="">-- Semua Program --</option>
                    @foreach($programs as $p)
                        <option value="{{ $p->id }}" {{ request('program_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-dark btn-sm w-100">Cari</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">No. Registrasi / NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Program & Kelas</th>
                    <th>Orang Tua / Kontak</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $st)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold font-monospace text-primary">{{ $st->registration_number }}</span>
                            @if($st->student_nis)
                                <div class="text-muted small">NIS: {{ $st->student_nis }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $st->full_name }}</div>
                            <small class="text-muted">{{ $st->gender_label }}, {{ $st->age ? $st->age . ' thn' : '' }} ({{ $st->school_origin ?? 'Pra-SD' }})</small>
                        </td>
                        <td>
                            <strong>{{ $st->program->name ?? '-' }}</strong>
                            <div class="text-muted small">{{ $st->bimbaClass->name ?? 'Belum Ditentukan' }}</div>
                        </td>
                        <td>
                            <div>{{ $st->parent->name ?? '-' }}</div>
                            <small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i>{{ $st->parent->phone ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ strtoupper($st->learning_mode) }}</span>
                        </td>
                        <td>
                            {!! $st->status_badge !!}
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.students.show', $st->id) }}" class="btn btn-light border" title="Detail Siswa">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.students.edit', $st->id) }}" class="btn btn-light border" title="Edit Biodata">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($st->status === 'pending')
                                    <form action="{{ route('admin.students.approve', $st->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui pendaftaran dan aktifkan siswa ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-success" title="Setujui Siswa">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            Tidak ada data siswa yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <small class="text-muted">Menampilkan {{ $students->firstItem() ?? 0 }} - {{ $students->lastItem() ?? 0 }} dari {{ $students->total() }} siswa</small>
        {{ $students->links() }}
    </div>
</div>
@endsection
