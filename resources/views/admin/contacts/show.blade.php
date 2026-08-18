@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('header_title', 'Detail Pesan')
@section('header_subtitle', 'Baca pesan dari pengunjung website')

@section('content')

<div class="mb-4">
    <a href="{{ route('contacts.index') }}" class="text-decoration-none text-secondary fw-medium">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Kotak Masuk
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($contact->name) }}&background=0d6efd&color=fff&size=64" class="rounded-circle" style="width: 48px; height: 48px;" alt="avatar">
                    <div>
                        <h5 class="mb-0 fw-bold">{{ $contact->name }}</h5>
                        <small class="text-muted">{{ $contact->email }}</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted small d-none d-md-block">{{ $contact->created_at->format('d M Y, H:i') }}</span>
                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus Pesan">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <h6 class="text-muted text-uppercase fw-bold mb-2" style="font-size: 12px;">Subjek</h6>
                <p class="fw-bold text-dark mb-4">{{ $contact->subject }}</p>
                
                <h6 class="text-muted text-uppercase fw-bold mb-2" style="font-size: 12px;">Isi Pesan</h6>
                <div class="bg-light p-3 rounded-3 text-dark" style="white-space: pre-wrap;">{{ $contact->message }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Balas Pesan</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                <form action="{{ route('contacts.reply', $contact->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-medium">Kepada</label>
                        <input type="email" class="form-control-plaintext" value="{{ $contact->email }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="reply_subject" class="form-label fw-medium">Subjek</label>
                        <input type="text" class="form-control" id="reply_subject" name="reply_subject" value="Re: {{ $contact->subject }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="reply_message" class="form-label fw-medium">Pesan</label>
                        <textarea class="form-control" id="reply_message" name="reply_message" rows="5" required placeholder="Tulis balasan Anda di sini..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-paper-plane me-2"></i> Kirim Balasan</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection