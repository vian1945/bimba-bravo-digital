@extends('layouts.tutor')

@section('title', 'Siswa Binaan Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-people text-primary me-2"></i>Daftar Siswa Binaan</h3>
        <p class="text-muted mb-0">Informasi profil belajar siswa yang terdaftar di kelas dan bimbingan Anda.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Siswa</th>
                        <th>NISB</th>
                        <th>Program</th>
                        <th>Kelas / Rombel</th>
                        <th>Orang Tua / Wali</th>
                        <th>Kontak Darurat</th>
                        <th class="text-end pe-4">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $st)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle bg-primary-subtle text-primary fw-bold">
                                    {{ substr($st->full_name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $st->full_name }}</div>
                                    <small class="text-muted">{{ $st->nickname ? 'Panggilan: ' . $st->nickname : '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-mono small text-secondary">
                            {{ $st->registration_number }}
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $st->program->name ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="fw-medium text-dark">{{ $st->bimbaClass->name ?? 'Reguler' }}</span>
                        </td>
                        <td>
                            <span class="text-dark">{{ $st->parent->name ?? '-' }}</span>
                        </td>
                        <td>
                            @if(!empty($st->emergency_contact_phone))
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $st->emergency_contact_phone) }}" target="_blank" class="text-decoration-none text-success small">
                                    <i class="bi bi-whatsapp me-1"></i> {{ $st->emergency_contact_phone }}
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('tutor.students.show', $st->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bi bi-person-lines-fill me-1"></i> Profil Belajar
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-person-x text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada siswa yang ditugaskan</h6>
                            <p class="text-muted small mb-0">Siswa akan otomatis muncul ketika Admin menempatkan siswa di kelas binaan Anda.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($students->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $students->links() }}
    </div>
    @endif
</div>
@endsection
