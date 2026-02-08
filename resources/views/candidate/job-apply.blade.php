@extends('layouts.landing')

@section('title', 'Lamar Pekerjaan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Formulir Lamaran Pekerjaan</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary me-3">
                            <i class="fas fa-briefcase fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $job->title }}</h5>
                            <p class="text-muted mb-0">{{ $job->company }} &bull; {{ $job->countryRef->name ?? 'Luar Negeri' }}</p>
                        </div>
                    </div>

                    <form action="{{ route('candidate.jobs.store', $job->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        {{-- 1. Kelengkapan Profil --}}
                        <h6 class="fw-bold mb-3 border-bottom pb-2">1. Kelengkapan Profil</h6>
                        <div class="list-group mb-4">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold">Data Diri & Kontak</span>
                                    <div class="small text-muted">Nama, Email, No. HP, Alamat</div>
                                </div>
                                @if($isProfileComplete)
                                    <i class="fas fa-check-circle text-success fs-4"></i>
                                @else
                                    <a href="{{ route('candidate.profile') }}" class="btn btn-sm btn-outline-primary">Lengkapi</a>
                                @endif
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold">CV / Resume</span>
                                    <div class="small text-muted">Dokumen CV terbaru</div>
                                </div>
                                @if($hasResume)
                                    <i class="fas fa-check-circle text-success fs-4"></i>
                                @else
                                    <div class="d-flex align-items-center">
                                        <input type="file" name="cv" class="form-control form-control-sm me-2" required>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- 2. Dokumen Pendukung --}}
                        <h6 class="fw-bold mb-3 border-bottom pb-2">2. Dokumen Pendukung (Opsional)</h6>
                        <div class="mb-4">
                            <label class="form-label">Sertifikat / Dokumen Tambahan</label>
                            <input type="file" name="documents[]" class="form-control" multiple>
                            <div class="form-text">Format: PDF, JPG, PNG. Max 2MB per file.</div>
                        </div>

                        {{-- 3. Persetujuan --}}
                        <h6 class="fw-bold mb-3 border-bottom pb-2">3. Persetujuan</h6>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="agree_terms" id="agreeTerms" required>
                            <label class="form-check-label" for="agreeTerms">
                                Saya menyatakan bahwa data yang saya berikan adalah benar dan saya bersedia mengikuti proses seleksi serta pelatihan yang diwajibkan (termasuk pelatihan bahasa Level 1 dst).
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-3 fw-bold" {{ !$isProfileComplete ? 'disabled' : '' }}>
                                <i class="fas fa-paper-plane me-2"></i> Kirim Lamaran
                            </button>
                            <a href="{{ route('candidate.jobs.show', $job->id) }}" class="btn btn-light text-muted">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
