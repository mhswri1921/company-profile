@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('header_title', 'Edit Artikel')
@section('header_subtitle', 'Perbarui informasi dan isi artikel')

@section('content')

<style>
    .image-upload-area {
        position: relative;
        width: 100%;
        aspect-ratio: 16/9;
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
    <a href="{{ route('admin.articles.index') }}" class="text-decoration-none text-secondary fw-medium">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Artikel
    </a>
</div>

<form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Konten Artikel</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-medium">Judul Artikel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $article->title) }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label fw-medium">Isi Artikel <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="12">{{ old('content', $article->content) }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Pengaturan Publikasi</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium d-block">Thumbnail</label>
                        <div class="image-upload-area mb-2" onclick="document.getElementById('image').click()">
                            @if (old('image', $article->thumbnail))
                                <img id="image-preview" src="{{ asset('storage/' . old('image', $article->thumbnail)) }}" alt="Image Preview" style="display: block;">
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
                        <label for="author" class="form-label fw-medium">Penulis <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="author" name="author" value="{{ old('author', $article->author) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="published_at" class="form-label fw-medium">Tanggal Publish</label>
                        <input type="date" class="form-control" id="published_at" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d')) }}">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>Published (Tampil di website)</option>
                            <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Draft (Sembunyikan sementara)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('admin.articles.index') }}" class="btn btn-light px-4">Batal</a>
        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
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