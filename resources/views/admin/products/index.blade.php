@extends('layouts.admin')

@section('title', 'Katalog Produk & Modul')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-box-seam text-primary me-2"></i>Produk & Modul Belajar</h3>
        <p class="text-muted mb-0">Kelola buku materi, lembar kerja (worksheet), seragam, dan modul bimbingan.</p>
    </div>
    <div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk Baru
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $product->image ? asset($product->image) : 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=150&q=80' }}" 
                                     alt="{{ $product->name }}" class="rounded-3 object-fit-cover shadow-sm" style="width: 50px; height: 50px;">
                                <div>
                                    <div class="fw-semibold text-dark">{{ $product->name }}</div>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;">{{ Str::limit($product->description, 50) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $product->category }}</span>
                        </td>
                        <td class="fw-bold text-primary">
                            {{ $product->price_label }}
                        </td>
                        <td>
                            @if($product->stock === null)
                                <span class="badge bg-secondary">Belum dikonfirmasi</span>
                            @elseif($product->stock > 10)
                                <span class="badge bg-success-subtle text-success">{{ $product->stock }} unit</span>
                            @elseif($product->stock > 0)
                                <span class="badge bg-warning-subtle text-warning">{{ $product->stock }} unit (Menipis)</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">Habis</span>
                            @endif
                        </td>
                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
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
                            <i class="bi bi-box-seam text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada data produk</h6>
                            <p class="text-muted small mb-3">Tambahkan buku latihan, lembar aktivitas, atau seragam bimbel.</p>
                            <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-plus me-1"></i> Tambah Produk Baru
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
