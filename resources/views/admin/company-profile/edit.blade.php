@extends('layouts.admin')

@section('title', 'Edit Company Profile')
@section('header_title', 'Company Profile')
@section('header_subtitle', 'Perbarui informasi dan detail perusahaan Anda')

@section('content')

@if (session('success'))
<div class="alert alert-success d-flex align-items-center" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    <div>{{ session('success') }}</div>
</div>
@endif

<form action="{{ route('company-profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Informasi Dasar</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="company_name" class="form-label fw-medium">Nama Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name', $company->company_name) }}" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $company->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-medium">Telepon <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $company->phone) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label fw-medium">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="address" name="address" rows="3" required>{{ old('address', $company->address) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Konten Profil</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="about" class="form-label fw-medium">Tentang Perusahaan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="about" name="about" rows="4" required>{{ old('about', $company->about) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="history" class="form-label fw-medium">Sejarah</label>
                        <textarea class="form-control" id="history" name="history" rows="4">{{ old('history', $company->history) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="vision" class="form-label fw-medium">Visi</label>
                            <textarea class="form-control" id="vision" name="vision" rows="3">{{ old('vision', $company->vision) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="mission" class="form-label fw-medium">Misi</label>
                            <textarea class="form-control" id="mission" name="mission" rows="3">{{ old('mission', $company->mission) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Logo Perusahaan</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3 d-flex justify-content-center">
                        <div style="width: 200px; height: 200px; border: 2px dashed #dee2e6; border-radius: 12px; overflow: hidden; display: flex; align-items: center; justify-content: center; cursor: pointer;" onclick="document.getElementById('logo').click()">
                            @if (!empty($company->logo) && file_exists(public_path('storage/' . $company->logo)))
                                <img id="logo-preview" src="{{ asset('storage/' . $company->logo) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain; padding: 1rem;">
                            @else
                                <img id="logo-preview" src="https://ui-avatars.com/api/?name=Logo&background=f8f9fa&color=adb5bd&size=128" alt="Logo" style="width: 100%; height: 100%; object-fit: contain; padding: 1rem;">
                            @endif
                        </div>
                    </div>
                    <input type="file" id="logo" name="logo" class="d-none" accept="image/png, image/jpeg" onchange="previewLogo(event)">
                    <label for="logo" class="btn btn-light w-100"><i class="fas fa-upload me-2"></i> Pilih Gambar</label>
                    <small class="text-muted d-block mt-2">Kosongkan jika tidak ingin mengubah logo.</small>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-light px-4">Batal</a>
        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
    </div>
</form>

@endsection

@push('scripts')
<script>
    function previewLogo(event) {
        const input = event.target;
        const preview = document.getElementById('logo-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush