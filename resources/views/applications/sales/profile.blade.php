@extends('layouts.landing')

@section('title', 'Profil Sales Partner')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-3 mb-4">
        <!-- Sidebar Menu -->
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu Mitra
                    </div>
                    <a href="{{ route('mitra.dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2 text-primary"></i> Dashboard
                    </a>
                    <a href="{{ route('mitra.profile') }}" class="list-group-item list-group-item-action py-3 active">
                        <i class="fas fa-user-circle me-2 text-white"></i> Profil Sales
                    </a>
                    <a href="{{ route('sales.documents') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-folder-open me-2 text-warning"></i> Dokumentasi Sales
                    </a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="list-group-item list-group-item-action py-3 text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h4 class="mb-0 fw-bold text-primary"><i class="fas fa-building me-2"></i>Profil Sales Partner</h4>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('mitra.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row g-4">
                        <!-- Foto Profil -->
                        <div class="col-12 text-center mb-4">
                            <div class="position-relative d-inline-block">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle shadow-sm object-fit-cover" style="width: 150px; height: 150px;">
                                @else
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center shadow-sm" style="width: 150px; height: 150px;">
                                        <i class="fas fa-building fa-4x text-secondary opacity-50"></i>
                                    </div>
                                @endif
                                <label for="avatar" class="position-absolute bottom-0 end-0 bg-white rounded-circle shadow p-2 cursor-pointer" style="cursor: pointer;">
                                    <i class="fas fa-camera text-primary"></i>
                                    <input type="file" id="avatar" name="avatar" class="d-none" accept="image/*" onchange="previewImage(this)">
                                </label>
                            </div>
                            <p class="text-muted small mt-2">Klik ikon kamera untuk mengubah logo/foto.</p>
                        </div>

                        <!-- Data Akun (User) -->
                        <div class="col-12">
                            <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Informasi Akun</h6>
                        </div>

                        <div class="col-md-6">
                            <label for="name" class="form-label fw-bold">Nama Penanggung Jawab / User</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold">Email Login</label>
                            <input type="email" class="form-control bg-light" id="email" value="{{ $user->email }}" readonly disabled>
                            <small class="text-muted">Email tidak dapat diubah.</small>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold">Nomor Telepon / WhatsApp</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08123456789">
                        </div>

                        <!-- Data Sales Partner -->
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Detail Sales Partner</h6>
                        </div>

                        <div class="col-md-12">
                            <label for="institution_name" class="form-label fw-bold">Nama Sales / Perusahaan</label>
                            <input type="text" class="form-control" id="institution_name" name="institution_name" value="{{ old('institution_name', $salesPartner->company_name ?? $user->name . ' Sales') }}" placeholder="Contoh: Sales Team A" required>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-bold">Alamat</label>
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Jl. Raya No. 123, Kota...">{{ old('address', $salesPartner->address ?? '') }}</textarea>
                        </div>

                        <!-- Logo & Documents Section -->
                        <div class="col-12 mt-4">
                             <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Logo & Dokumen Legalitas</h6>
                        </div>

                        <div class="col-md-6">
                            <label for="logo" class="form-label fw-bold">Logo Sales / Perusahaan</label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG. Maks: 2MB.</small>
                             @php
                                $logoPath = null;
                                if(isset($salesPartner) && $salesPartner->logo) $logoPath = $salesPartner->logo;
                            @endphp
                            @if($logoPath)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $logoPath) }}" alt="Logo" style="height: 80px;" class="img-thumbnail">
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="documents" class="form-label fw-bold">Dokumen Legalitas</label>
                            <input type="file" class="form-control" id="documents" name="documents[]" multiple>
                            <small class="text-muted">Bisa upload banyak file (PDF/Gambar).</small>
                             @php
                                $docs = [];
                                if(isset($salesPartner) && $salesPartner->documents) $docs = $salesPartner->documents;
                            @endphp
                            @if(!empty($docs))
                                <div class="mt-2">
                                    <small><strong>File Tersimpan:</strong></small>
                                    <ul class="list-unstyled small">
                                    @foreach($docs as $index => $doc)
                                        <li><a href="{{ asset('storage/' . $doc) }}" target="_blank" class="text-decoration-none"><i class="fas fa-file-alt me-1"></i> Dokumen {{ $index + 1 }}</a></li>
                                    @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <div class="col-12 mt-5 text-end">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                input.parentElement.previousElementSibling.src = e.target.result;
                // If the previous element was the placeholder div, replace it with img
                if (input.parentElement.previousElementSibling.tagName === 'DIV') {
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'rounded-circle shadow-sm object-fit-cover';
                    img.style.width = '150px';
                    img.style.height = '150px';
                    input.parentElement.parentElement.replaceChild(img, input.parentElement.previousElementSibling);
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
