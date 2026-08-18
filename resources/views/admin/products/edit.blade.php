@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('header_title', 'Edit Produk')
@section('header_subtitle', 'Perbarui detail produk di bawah ini')

@section('content')

<style>
    .image-upload-area {
        position: relative;
        width: 100%;
        aspect-ratio: 1/1;
        background-color: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: pointer;
    }
    .image-upload-area:hover { border-color: #0d6efd; }
    .image-upload-area img { width: 100%; height: 100%; object-fit: cover; }
    .placeholder-icon { text-align: center; color: #adb5bd; }
</style>

<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" class="text-decoration-none text-secondary fw-medium">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Produk
    </a>
</div>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Informasi Produk</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="location" class="form-label fw-medium">Lokasi</label>
                            <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $product->location) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="price" class="form-label fw-medium">Harga</label>
                            <input type="text" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-medium">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="6">{{ old('description', $product->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Media & Status</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium d-block">Gambar Utama</label>
                        <div class="image-upload-area mb-2" onclick="document.getElementById('image').click()">
                            @if (old('image', $product->image))
                                <img id="image-preview" src="{{ asset('storage/' . old('image', $product->image)) }}" alt="Image Preview" style="display: block;">
                                <div class="placeholder-icon" id="placeholder-icon" style="display: none;">
                            @else
                                <img id="image-preview" src="#" alt="Image Preview" style="display: none;">
                                <div class="placeholder-icon" id="placeholder-icon">
                            @endif
                                <i class="fas fa-image fs-1 mb-2"></i>
                                <p class="mb-0 small">Klik untuk ganti gambar</p>
                            </div>
                        </div>
                        <input type="file" id="image" name="image" class="d-none" accept="image/png, image/jpeg" onchange="previewImage(event)">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label fw-medium">Status Ketersediaan</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Aktif" {{ old('status', $product->status) == 'Aktif' ? 'selected' : '' }}>Tersedia (Tampil di website)</option>
                            <option value="Nonaktif" {{ old('status', $product->status) == 'Nonaktif' ? 'selected' : '' }}>Tidak Tersedia (Sembunyikan)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('admin.products.index') }}" class="btn btn-light px-4">Batal</a>
        <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-2"></i> Simpan Perubahan
        </button>
    </div>
</form>

@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('placeholder-icon');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush