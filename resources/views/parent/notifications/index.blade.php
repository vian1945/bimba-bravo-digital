@extends('layouts.parent')

@section('title', 'Notifikasi & Pengumuman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-bell text-primary me-2"></i>Notifikasi & Informasi Akun</h3>
        <p class="text-muted mb-0">Pemberitahuan resmi mengenai tagihan pembayaran, nilai evaluasi baru, dan jadwal bimbingan.</p>
    </div>
    @if($notifications->where('is_read', false)->count() > 0)
    <div>
        <form action="{{ route('parent.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-primary rounded-pill btn-sm">
                <i class="bi bi-check2-all me-1"></i> Tandai Semua Sudah Dibaca
            </button>
        </form>
    </div>
    @endif
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse($notifications as $notif)
            <div class="list-group-item p-4 {{ !$notif->is_read ? 'bg-primary-subtle bg-opacity-25' : '' }} border-0 border-bottom">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <div class="d-flex align-items-center gap-2">
                        @if(!$notif->is_read)
                            <span class="badge bg-primary rounded-pill p-1"></span>
                        @endif
                        <h6 class="fw-bold text-dark mb-0">{{ $notif->title }}</h6>
                    </div>
                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                </div>
                <p class="text-secondary mb-3 small">{{ $notif->message }}</p>

                <div class="d-flex gap-2">
                    @if($notif->link_url)
                        <form action="{{ route('parent.notifications.read', $notif->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                                Buka Tautan <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </form>
                    @elseif(!$notif->is_read)
                        <form action="{{ route('parent.notifications.read', $notif->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                Tandai Dibaca
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="p-5 text-center">
                <i class="bi bi-bell-slash text-muted fs-1 d-block mb-2"></i>
                <h6 class="fw-semibold text-dark">Tidak ada notifikasi</h6>
                <p class="text-muted small mb-0">Semua informasi penting telah Anda baca.</p>
            </div>
            @endforelse
        </div>
    </div>
    @if($notifications->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
