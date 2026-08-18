@extends('layouts.admin')

@section('title', 'Daftar Produk')
@section('header_title', 'Manajemen Produk')
@section('header_subtitle', 'Kelola daftar properti atau produk yang ditampilkan di website')

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 p-4">
        <div class="position-relative w-100" style="max-width: 300px;">
            <span class="position-absolute top-50 translate-middle-y ms-3 text-muted">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" class="form-control ps-5" placeholder="Cari nama produk...">
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light"><i class="fas fa-filter me-1"></i> Filter</button>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Tambah Produk</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted text-uppercase" style="font-size: 12px;">
                    <tr>
                        <th class="ps-4">Produk</th>
                        <th>Lokasi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://ui-avatars.com/api/?name=P&background=e2e8f0&color=475569&size=64' }}" class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;" alt="{{ $product->name }}">
                                <div>
                                    <p class="mb-0 fw-bold text-dark">{{ $product->name }}</p>
                                    <small class="text-muted d-block text-truncate" style="max-width: 200px;">{{ $product->description }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $product->location ?? '-' }}</td>
                        <td class="fw-bold text-dark">{{ $product->price ?? '-' }}</td>
                        <td>
                            @if ($product->status == 'Aktif')
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill"><i class="fas fa-circle me-1" style="font-size: 8px;"></i> Aktif</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill"><i class="fas fa-circle me-1" style="font-size: 8px;"></i> Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-light text-primary" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus Produk">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fas fa-box-open fs-1 mb-3 d-block opacity-50"></i>
                            Belum ada produk yang ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        <p class="text-muted mb-0">Total: <span class="fw-bold text-dark">{{ $products->count() }}</span> produk</p>
    </div>
</div>

@endsection