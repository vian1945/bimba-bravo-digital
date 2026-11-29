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
<div id="reader-canvas" class="bg-white border rounded-4 overflow-auto p-2 mb-4" style="height: min(72vh, 760px); min-height: 280px; touch-action: pan-y pinch-zoom;">
    <img id="reader-image" draggable="false" src="{{ route('materials.page', ['material' => $material, 'page' => $page]) }}" alt="{{ $material->title }}, halaman {{ $page }}" style="display:block;max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;margin:auto;">
</div>
<p id="reader-hint" class="text-muted small" aria-live="polite">Di HP, geser gambar ke kiri untuk halaman berikutnya atau ke kanan untuk sebelumnya. Tombol navigasi tetap dapat digunakan.</p>
@endsection
@section('scripts')
<script>
(() => {
const canvas = document.getElementById('reader-canvas');
const zoomButton = document.getElementById('reader-zoom');
const hint = document.getElementById('reader-hint');
const previous = @json($page > 1 ? route('materials.read', ['material' => $material, 'page' => $page - 1]) : null);
const next = @json($page < $total ? route('materials.read', ['material' => $material, 'page' => $page + 1]) : null);
let start = null;
let navigating = false;
zoomButton.addEventListener('click', function () {
    const image = document.getElementById('reader-image');
    const enlarged = this.getAttribute('aria-pressed') !== 'true';
    image.style.maxWidth = enlarged ? 'none' : '100%';
    image.style.maxHeight = enlarged ? 'none' : '100%';
    this.setAttribute('aria-pressed', String(enlarged));
    this.textContent = enlarged ? 'Sesuaikan layar' : 'Perbesar gambar';
    canvas.style.touchAction = enlarged ? 'auto' : 'pan-y pinch-zoom';
    start = null;
    hint.textContent = enlarged
        ? 'Gambar diperbesar. Geser untuk melihat gambar; gunakan tombol untuk mengganti halaman.'
        : 'Geser ke kiri untuk halaman berikutnya atau ke kanan untuk sebelumnya.';
});
canvas.addEventListener('touchstart', event => {
    start = event.touches.length === 1 && zoomButton.getAttribute('aria-pressed') !== 'true'
        ? {x: event.touches[0].clientX, y: event.touches[0].clientY, time: Date.now()} : null;
}, {passive: true});
canvas.addEventListener('touchcancel', () => { start = null; }, {passive: true});
canvas.addEventListener('touchend', event => {
    const origin = start;
    start = null;
    if (!origin || navigating || event.touches.length || event.changedTouches.length !== 1 || zoomButton.getAttribute('aria-pressed') === 'true') return;
    const dx = event.changedTouches[0].clientX - origin.x;
    const dy = event.changedTouches[0].clientY - origin.y;
    if (Date.now() - origin.time > 1000 || Math.abs(dx) < 60 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
    const destination = dx < 0 ? next : previous;
    if (!destination) {
        hint.textContent = dx < 0 ? 'Ini halaman terakhir.' : 'Ini halaman pertama.';
        return;
    }
    navigating = true;
    window.location.assign(destination);
}, {passive: true});
})();
</script>
@endsection
