@extends('layouts.admin')

@section('title', 'Galeri & Dokumentasi Kegiatan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-images text-info me-2"></i>Galeri & Kegiatan Bimbel</h3>
        <p class="text-muted mb-0">Kelola foto kegiatan belajar, outing class, milestone, dan prestasi anak.</p>
    </div>
    <div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> Tambah Foto Baru
        </a>
    </div>
</div>

<div class="row g-4">
    @forelse($galleries as $gal)
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="position-relative">
                <img src="{{ Str::startsWith($gal->image_path, 'http') ? $gal->image_path : asset($gal->image_path) }}" 
                     alt="{{ $gal->title }}" class="card-img-top object-fit-cover" style="height: 180px;">
                <span class="position-absolute top-0 start-0 m-2 badge bg-dark bg-opacity-75 rounded-pill">
                    {{ $gal->category }}
                </span>
                @if(!$gal->is_published)
                    <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark rounded-pill">
                        Draft
                    </span>
                @endif
            </div>
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div>
                    <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $gal->title }}</h6>
                    <small class="text-muted d-block mb-2">
                        <i class="bi bi-calendar3 me-1"></i> {{ $gal->event_date ? \Carbon\Carbon::parse($gal->event_date)->format('d M Y') : 'Umum' }}
                    </small>
                    <p class="small text-secondary mb-3 text-truncate" style="max-height: 40px;">
                        {{ $gal->description ?? '-' }}
                    </p>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <span class="small text-muted">{{ $gal->is_published ? 'Tampil Publik' : 'Disembunyikan' }}</span>
                    <div class="btn-group">
                        <a href="{{ route('admin.galleries.edit', $gal->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.galleries.destroy', $gal->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini dari galeri?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-images text-muted fs-1 mb-2"></i>
            <h6 class="fw-bold text-dark">Belum ada dokumentasi di galeri</h6>
            <p class="text-muted small mb-3">Unggah momen ceria anak-anak saat belajar di BIMBA BRAVO.</p>
            <div>
                <a href="{{ route('admin.galleries.create') }}" class="btn btn-sm btn-primary rounded-pill">
                    <i class="bi bi-plus me-1"></i> Tambah Foto Kegiatan
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($galleries->hasPages())
<div class="mt-4">
    {{ $galleries->links() }}
</div>
@endif
@endsection
