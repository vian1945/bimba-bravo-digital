@extends('layouts.admin')

@section('title', 'Kelola Absensi')
@section('page_title', 'Monitoring & Koreksi Absensi Siswa')

@section('content')
<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div>
                <span class="small text-secondary fw-semibold">Hadir</span>
                <h3 class="fw-bold text-success mb-0">{{ $stats['hadir'] }}</h3>
            </div>
            <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-check-lg"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div>
                <span class="small text-secondary fw-semibold">Izin</span>
                <h3 class="fw-bold text-info mb-0">{{ $stats['izin'] }}</h3>
            </div>
            <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-info-circle"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div>
                <span class="small text-secondary fw-semibold">Sakit</span>
                <h3 class="fw-bold text-warning mb-0">{{ $stats['sakit'] }}</h3>
            </div>
            <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-heart-pulse"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div>
                <span class="small text-secondary fw-semibold">Alpa (Tanpa Keterangan)</span>
                <h3 class="fw-bold text-danger mb-0">{{ $stats['alpa'] }}</h3>
            </div>
            <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-x-circle"></i></div>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0">Catatan Absensi Seluruh Kelas</h5>
            <small class="text-secondary">Pencatatan absensi harian dan riwayat perubahan audit</small>
        </div>
        <a href="{{ route('admin.attendances.unrecorded') }}" class="btn btn-outline-warning text-dark btn-sm rounded-pill">
            <i class="bi bi-exclamation-triangle me-1"></i> Pantau Jadwal Belum Diabsen
        </a>
    </div>

    <!-- Filter Form -->
    <div class="p-3 bg-light border-bottom">
        <form action="{{ route('admin.attendances.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ request('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="alpa" {{ request('status') === 'alpa' ? 'selected' : '' }}>Alpa</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="tutor_id" class="form-select form-select-sm">
                    <option value="">-- Semua Tutor --</option>
                    @foreach($tutors as $t)
                        <option value="{{ $t->id }}" {{ request('tutor_id') == $t->id ? 'selected' : '' }}>{{ $t->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="student_id" class="form-select form-select-sm">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($students as $st)
                        <option value="{{ $st->id }}" {{ request('student_id') == $st->id ? 'selected' : '' }}>{{ $st->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-dark btn-sm px-4">Terapkan Filter</button>
                <a href="{{ route('admin.attendances.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Program</th>
                    <th>Tutor Penginput</th>
                    <th>Status</th>
                    <th>Catatan Tutor</th>
                    <th>Audit Koreksi</th>
                    <th class="text-end pe-4">Aksi Koreksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $att->date->format('d M Y') }}</td>
                        <td>
                            <strong class="text-dark">{{ $att->student->full_name ?? '-' }}</strong>
                            <div class="text-muted small">No: {{ $att->student->registration_number ?? '-' }}</div>
                        </td>
                        <td>{{ $att->student->program->name ?? '-' }}</td>
                        <td>{{ $att->tutor->user->name ?? '-' }}</td>
                        <td>{!! $att->status_badge !!}</td>
                        <td>{{ $att->notes ?: '-' }}</td>
                        <td>
                            @if($att->correction_note)
                                <small class="text-warning fw-semibold"><i class="bi bi-pencil-fill me-1"></i> {{ $att->correction_note }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="openCorrectModal('{{ $att->id }}', '{{ $att->student->full_name }}', '{{ $att->status }}')">
                                <i class="bi bi-pencil-square"></i> Koreksi
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada catatan absensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        {{ $attendances->links() }}
    </div>
</div>

<!-- Modal Koreksi Absensi -->
<div class="modal fade" id="correctModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="correctForm" action="" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="bi bi-shield-check me-2"></i> Koreksi Catatan Absensi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-secondary mb-3">
                        Koreksi absensi untuk siswa: <strong id="modalStudentName" class="text-dark"></strong>
                    </p>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status Kehadiran Baru <span class="text-danger">*</span></label>
                        <select name="status" id="modalStatus" class="form-select" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpa">Alpa</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alasan Koreksi (Audit Log) <span class="text-danger">*</span></label>
                        <textarea name="correction_reason" class="form-control" rows="3" required placeholder="Contoh: Salah klik saat tutor menginput absensi / surat sakit susulan diterima ortu..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold px-4">Simpan Koreksi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openCorrectModal(id, studentName, currentStatus) {
        document.getElementById('modalStudentName').innerText = studentName;
        document.getElementById('modalStatus').value = currentStatus;
        document.getElementById('correctForm').action = "/admin/attendances/" + id + "/correct";
        new bootstrap.Modal(document.getElementById('correctModal')).show();
    }
</script>
@endsection
