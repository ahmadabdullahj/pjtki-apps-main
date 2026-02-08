@extends('layouts.landing')

@section('title', $job->title)

@section('content')
<div class="container py-5">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('candidate.jobs') }}">Lowongan</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $job->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            {{-- Header --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                         <div class="rounded-3 {{ $job->image ? 'overflow-hidden' : 'bg-primary bg-opacity-10 p-3 text-primary' }}" style="width: 80px; height: 80px;">
                            @if($job->image)
                                <img src="{{ asset('storage/' . $job->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $job->title }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 w-100">
                                    <i class="fas fa-briefcase fa-3x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="ms-3">
                            <h3 class="fw-bold mb-1">{{ $job->title }}</h3>
                            <p class="text-muted mb-0">{{ $job->company ?? 'Perusahaan Mitra' }} &bull; {{ $job->countryRef->name ?? 'Luar Negeri' }}</p>
                        </div>
                    </div>
                    
                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Gaji Bulanan</small>
                                <span class="fw-bold text-success">Rp {{ number_format($job->salary, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Tipe Kontrak</small>
                                <span class="fw-bold">{{ $job->contract_type }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Batas Lamaran</small>
                                <span class="fw-bold text-danger">{{ $job->deadline ? $job->deadline->format('d M Y') : 'Secepatnya' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Deskripsi Pekerjaan</h5>
                    <div class="text-secondary">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                    
                    <h5 class="fw-bold mt-4 mb-3">Persyaratan</h5>
                    <div class="text-secondary">
                        {!! nl2br(e($job->requirements)) !!}
                    </div>
                </div>
            </div>

            {{-- Required Training Info --}}
            @if(!empty($requiredTrainings))
            <div class="card border-0 shadow-sm mb-4 border-start border-4 border-info">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-graduation-cap text-info fs-3 me-3"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Pelatihan Wajib</h5>
                            <p class="text-muted small mb-0">Pekerjaan ini memerlukan sertifikasi/pelatihan berikut:</p>
                        </div>
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach($requiredTrainings as $training)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">{{ $training->title }}</span>
                                <span class="badge bg-info bg-opacity-10 text-info ms-2">Level {{ $training->level }}</span>
                            </div>
                            <span class="text-muted small">{{ $training->duration }} Jam</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Tertarik Melamar?</h5>
                    <p class="text-muted small mb-4">Pastikan profil dan dokumen Anda sudah lengkap sebelum melamar.</p>
                    
                    @if($hasApplied)
                        <div class="alert alert-success border-0 d-flex align-items-center">
                            <i class="fas fa-check-circle me-2"></i>
                            <div>Anda sudah melamar posisi ini.</div>
                        </div>
                        <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-primary w-100">Cek Status Lamaran</a>
                    @else
                        <a href="{{ route('candidate.jobs.apply', $job->id) }}" class="btn btn-primary w-100 py-2 fw-bold mb-3">
                            Apply Sekarang <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                        
                        <div class="d-flex align-items-center justify-content-center text-muted small">
                            <i class="fas fa-shield-alt me-1"></i> Proses Aman & Terverifikasi
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
