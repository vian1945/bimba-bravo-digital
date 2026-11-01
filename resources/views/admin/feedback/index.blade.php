@extends('layouts.admin')

@section('title', 'Kritik & Saran Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-chat-square-quote text-warning me-2"></i>Kritik & Saran Pengguna</h3>
        <p class="text-muted mb-0">Kelola masukan, pertanyaan, evaluasi layanan dari orang tua dan pengunjung web.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.feedback.index') }}" class="btn btn-outline-secondary rounded-pill btn-sm {{ !request('status') ? 'active' : '' }}">Semua</a>
        <a href="{{ route('admin.feedback.index', ['status' => 'baru']) }}" class="btn btn-outline-warning rounded-pill btn-sm {{ request('status') === 'baru' ? 'active' : '' }}">Baru</a>
        <a href="{{ route('admin.feedback.index', ['status' => 'diproses']) }}" class="btn btn-outline-info rounded-pill btn-sm {{ request('status') === 'diproses' ? 'active' : '' }}">Diproses</a>
        <a href="{{ route('admin.feedback.index', ['status' => 'selesai']) }}" class="btn btn-outline-success rounded-pill btn-sm {{ request('status') === 'selesai' ? 'active' : '' }}">Selesai</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Pengirim</th>
                        <th>Kategori</th>
                        <th>Subjek / Pesan</th>
                        <th>Status</th>
                        <th>Waktu Masuk</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feedbacks as $fb)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">{{ $fb->name }}</div>
                            <small class="text-muted">{{ $fb->email }}</small>
                            @if($fb->phone)
                                <div class="small text-muted"><i class="bi bi-whatsapp text-success me-1"></i>{{ $fb->phone }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $fb->category }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $fb->subject }}</div>
                            <small class="text-muted text-truncate d-inline-block" style="max-width: 320px;">
                                {{ Str::limit($fb->message, 80) }}
                            </small>
                        </td>
                        <td>
                            @if($fb->status === 'baru')
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Baru</span>
                            @elseif($fb->status === 'diproses')
                                <span class="badge bg-info-subtle text-info border border-info-subtle">Sedang Diproses</span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai Ditindaklanjuti</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $fb->created_at->diffForHumans() }}</small>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('admin.feedback.show', $fb->id) }}" class="btn btn-sm btn-outline-primary" title="Tindak Lanjuti">
                                    <i class="bi bi-reply"></i> Respon
                                </a>
                                <form action="{{ route('admin.feedback.destroy', $fb->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kritik & saran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-chat-heart text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Tidak ada kritik dan saran</h6>
                            <p class="text-muted small mb-0">Semua masukan dari pengguna telah ditindaklanjuti dengan baik.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($feedbacks->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $feedbacks->links() }}
    </div>
    @endif
</div>
@endsection
