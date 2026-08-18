@extends('layouts.admin')

@section('title', 'Daftar Galeri')
@section('header_title', 'Manajemen Galeri')
@section('header_subtitle', 'Kelola dokumentasi dan foto-foto perusahaan')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Foto Galeri</h5>
        <p class="text-muted small mb-0">Total {{ $galleries->count() }} foto tersimpan.</p>
    </div>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary mt-3 mt-md-0"><i class="fas fa-plus me-1"></i> Tambah Galeri</a>
</div>

<div class="row g-4">
    @forelse ($galleries as $gallery)
    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="position-relative" style="padding-top: 100%; overflow: hidden;">
                <img src="{{ $gallery->image ? asset('storage/' . $gallery->image) : 'https://ui-avatars.com/api/?name=Foto&background=e2e8f0&color=475569&size=128' }}" class="position-absolute top-0 start-0 w-100 h-100" style="object-fit: cover;" alt="{{ $gallery->title }}">
                <div class="position-absolute top-0 end-0 p-2 d-flex gap-1">
                    <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-light btn-sm rounded-3 text-primary" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-light btn-sm rounded-3 text-danger" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <p class="mb-0 fw-bold text-dark text-truncate">{{ $gallery->title }}</p>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">
        <i class="fas fa-images fs-1 mb-3 d-block opacity-50"></i>
        <p>Belum ada foto di galeri.</p>
    </div>
    @endforelse
</div>

@endsection