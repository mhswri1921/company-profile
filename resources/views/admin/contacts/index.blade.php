@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('header_title', 'Pesan Masuk')
@section('header_subtitle', 'Baca dan kelola pesan dari pengunjung website')

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 p-4">
        <div class="d-flex align-items-center gap-2">
            <h5 class="mb-0 fw-bold">Kotak Masuk</h5>
            @php $unread = $messages->where('is_read', false)->count(); @endphp
            @if ($unread > 0)
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">{{ $unread }} Baru</span>
            @endif
        </div>
        <div class="position-relative w-100" style="max-width: 300px;">
            <span class="position-absolute top-50 translate-middle-y ms-3 text-muted">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" class="form-control ps-5" placeholder="Cari nama atau subjek...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted text-uppercase" style="font-size: 12px;">
                    <tr>
                        <th class="ps-4">Pengirim</th>
                        <th>Subjek</th>
                        <th class="d-none d-md-table-cell">Tanggal</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $message)
                    <tr class="{{ ! $message->is_read ? 'table-light' : '' }}">
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="position-relative">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($message->name) }}&background=e2e8f0&color=475569&size=64" class="rounded-circle" style="width: 36px; height: 36px;" alt="avatar">
                                    @if (! $message->is_read)
                                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-primary border border-2 border-white rounded-circle"></span>
                                    @endif
                                </div>
                                <div>
                                    <p class="mb-0 fw-bold text-dark">{{ $message->name }}</p>
                                    <small class="text-muted">{{ $message->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $message->subject }}</td>
                        <td class="d-none d-md-table-cell text-muted small">{{ $message->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('contacts.show', $message->id) }}" class="btn btn-sm btn-light text-primary" title="Lihat Pesan">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('contacts.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus Pesan">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="fas fa-envelope fs-1 mb-3 d-block opacity-50"></i>
                            Belum ada pesan masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection