@extends('layouts.admin')

@section('title', 'Daftar Artikel')
@section('header_title', 'Manajemen Artikel')
@section('header_subtitle', 'Kelola berita, blog, atau informasi terbaru perusahaan')

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 p-4">
        <div class="position-relative w-100" style="max-width: 300px;">
            <span class="position-absolute top-50 translate-middle-y ms-3 text-muted">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" class="form-control ps-5" placeholder="Cari judul artikel...">
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Tambah Artikel</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted text-uppercase" style="font-size: 12px;">
                    <tr>
                        <th class="ps-4">Thumbnail</th>
                        <th>Judul Artikel</th>
                        <th class="d-none d-md-table-cell">Penulis</th>
                        <th class="d-none d-lg-table-cell">Tanggal Publish</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                    <tr>
                        <td class="ps-4">
                            <img src="{{ $article->thumbnail ? asset('storage/' . $article->thumbnail) : 'https://ui-avatars.com/api/?name=A&background=e2e8f0&color=475569&size=128' }}" class="rounded-3" style="width: 64px; height: 48px; object-fit: cover;" alt="{{ $article->title }}">
                        </td>
                        <td>
                            <p class="mb-0 fw-bold text-dark">{{ $article->title }}</p>
                        </td>
                        <td class="d-none d-md-table-cell">
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($article->author) }}&background=e2e8f0&color=475569&size=64" class="rounded-circle" style="width: 28px; height: 28px;" alt="Author">
                                <span class="text-secondary">{{ $article->author }}</span>
                            </div>
                        </td>
                        <td class="d-none d-lg-table-cell text-secondary">
                            {{ optional($article->published_at)->format('d M Y') ?? '-' }}
                        </td>
                        <td>
                            @if ($article->status == 'published')
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Published</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Draft</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-light text-primary" title="Edit Artikel">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus Artikel">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-newspaper fs-1 mb-3 d-block opacity-50"></i>
                            Belum ada artikel yang ditulis.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        <p class="text-muted mb-0">Total: <span class="fw-bold text-dark">{{ $articles->count() }}</span> artikel</p>
    </div>
</div>

@endsection