@extends('layouts.admin')

@section('title', 'Kelola Akun Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-people-fill text-primary me-2"></i>Kelola Akun Pengguna</h3>
        <p class="text-muted mb-0">Manajemen akun login untuk Administrator, Tutor Pembimbing, dan Orang Tua Siswa.</p>
    </div>
    <div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Akun Pengguna
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, email, atau telepon..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select">
                    <option value="">-- Semua Peran / Hak Akses --</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="tutor" {{ request('role') === 'tutor' ? 'selected' : '' }}>Tutor / Pengajar</option>
                    <option value="parent" {{ request('role') === 'parent' ? 'selected' : '' }}>Orang Tua Siswa</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill w-100">Filter</button>
                @if(request()->hasAny(['search', 'role']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light rounded-pill"><i class="bi bi-x-circle"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Pengguna</th>
                        <th>Role Akses</th>
                        <th>Kontak Telepon</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle {{ $user->role === 'admin' ? 'bg-danger-subtle text-danger' : ($user->role === 'tutor' ? 'bg-info-subtle text-info' : 'bg-primary-subtle text-primary') }} fw-bold">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Administrator</span>
                            @elseif($user->role === 'tutor')
                                <span class="badge bg-info-subtle text-info border border-info-subtle">Tutor Pengajar</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Orang Tua Siswa</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-secondary">{{ $user->phone ?? '-' }}</small>
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $user->created_at->format('d M Y') }}</small>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <!-- Reset Password Modal Button -->
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#resetModal{{ $user->id }}" title="Reset Sandi">
                                    <i class="bi bi-key"></i>
                                </button>
                                
                                <!-- Toggle Active Status -->
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" 
                                            title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                        <i class="bi {{ $user->is_active ? 'bi-lock' : 'bi-unlock' }}"></i>
                                    </button>
                                </form>
                                @endif
                            </div>

                            <!-- Modal Reset Password -->
                            <div class="modal fade text-start" id="resetModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">Reset Kata Sandi Akun</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body py-3">
                                                <p class="text-muted small mb-3">Masukkan kata sandi baru untuk akun pengguna <strong>{{ $user->name }}</strong> ({{ $user->email }}).</p>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Kata Sandi Baru</label>
                                                    <input type="password" name="new_password" class="form-control" placeholder="Minimal 6 karakter" required minlength="6">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary rounded-pill">Simpan Sandi Baru</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-people text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Tidak ada data pengguna ditemukan</h6>
                            <p class="text-muted small mb-0">Coba ubah filter pencarian atau peran akun.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
