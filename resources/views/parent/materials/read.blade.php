@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.parent')
@section('title', 'Belajar — '.$material->title)
@section('page_title', 'Baca Modul')
@section('content')
<div class="mb-3">
    <a href="{{ auth()->user()->isAdmin() ? route('admin.materials.index') : route('parent.materials.index') }}" class="text-decoration-none">&larr; Kembali ke Materi</a>
    <h3 class="fw-bold mt-3">{{ $material->title }}</h3>
    <p class="text-muted mb-0">{{ $material->program->name }} · {{ $material->subject }}</p>
</div>
<div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
    <nav aria-label="Navigasi halaman modul" class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        @if($page > 1)
            <a class="btn btn-outline-primary" href="{{ route('materials.read', ['material' => $material, 'page' => $page - 1]) }}">&larr; Sebelumnya</a>
        @else
            <button class="btn btn-outline-secondary" disabled>Sebelumnya</button>
        @endif
        <span class="small fw-semibold">Halaman {{ $page }} / {{ $total }}</span>
        @if($page < $total)
            <a class="btn btn-primary" href="{{ route('materials.read', ['material' => $material, 'page' => $page + 1]) }}">Berikutnya &rarr;</a>
        @else
            <span class="badge bg-success">Halaman terakhir</span>
        @endif
    </nav>
    <form class="d-flex flex-wrap gap-2 align-items-center mt-3" method="GET" action="{{ route('materials.read', $material) }}">
        <label for="reader-page" class="small">Buka halaman</label>
        <input id="reader-page" name="page" type="number" min="1" max="{{ $total }}" value="{{ $page }}" class="form-control form-control-sm" style="width:90px" required>
        <button class="btn btn-sm btn-outline-secondary">Buka</button>
        <button id="reader-zoom" type="button" class="btn btn-sm btn-outline-secondary" aria-pressed="false">Perbesar gambar</button>
    </form>
</div>
<div id="reader-canvas" class="bg-white border rounded-4 overflow-auto p-2 mb-4" style="height: min(72vh, 760px); min-height: 280px;">
    <img id="reader-image" src="{{ route('materials.page', ['material' => $material, 'page' => $page]) }}" alt="{{ $material->title }}, halaman {{ $page }}" style="display:block;max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;margin:auto;">
</div>
<p class="text-muted small">Gunakan tombol Berikutnya untuk melanjutkan. Setelah diperbesar, geser gambar untuk melihat bagian lainnya.</p>
@endsection
@section('scripts')
<script>
document.getElementById('reader-zoom').addEventListener('click', function () {
    const image = document.getElementById('reader-image');
    const enlarged = this.getAttribute('aria-pressed') !== 'true';
    image.style.maxWidth = enlarged ? 'none' : '100%';
    image.style.maxHeight = enlarged ? 'none' : '100%';
    this.setAttribute('aria-pressed', String(enlarged));
    this.textContent = enlarged ? 'Sesuaikan layar' : 'Perbesar gambar';
});
</script>
@endsection
