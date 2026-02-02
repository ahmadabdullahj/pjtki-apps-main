@extends('layouts.landing')

@section('title', 'Dashboard Kandidat')

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden text-white" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
            <div class="card-body p-4 p-md-5 position-relative z-1">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-2">Selamat Datang, {{ $user->name }}!</h2>
                        <p class="mb-0 text-light opacity-75">Kandidat Pekerja Migran Indonesia</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <span class="badge bg-light text-primary rounded-pill px-3 py-2 fw-bold fs-6">
                            <i class="fas fa-check-circle me-1 small text-success"></i> Status: {{ ucfirst($user->status ?? 'Aktif') }}
                        </span>
                    </div>
                </div>
                <i class="fas fa-user-tie position-absolute text-white opacity-10" style="font-size: 10rem; right: -2rem; bottom: -3rem;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Menu Grid -->
@if(!$user->phone || !$user->phone_verified_at)
<div class="alert alert-warning border-0 shadow-sm mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="fas fa-exclamation-triangle fs-2 text-warning"></i>
        </div>
        <div class="flex-grow-1">
            <h5 class="alert-heading fw-bold mb-1">Verifikasi Nomor HP Diperlukan</h5>
            <p class="mb-0">Untuk keamanan dan notifikasi, mohon lengkapi dan verifikasi nomor HP Anda.</p>
        </div>
        <div class="ms-3">
            <a href="{{ route('candidate.profile') }}" class="btn btn-warning fw-bold text-dark">
                <i class="fas fa-mobile-alt me-2"></i>Verifikasi Sekarang
            </a>
        </div>
    </div>
</div>
@endif

<h4 class="fw-bold mb-3 text-secondary">Menu Utama</h4>
<div class="row g-4 mb-5">
    @php
    $menus = [
        ['icon' => 'fas fa-briefcase', 'color' => 'primary', 'label' => 'Lowongan Kerja', 'route' => 'candidate.jobs'],
        ['icon' => 'fas fa-user-tie', 'color' => 'success', 'label' => 'Job Mandiri', 'route' => 'jobs.independent.index'],
        ['icon' => 'fas fa-graduation-cap', 'color' => 'warning', 'label' => 'Pelatihan Saya', 'route' => 'candidate.trainings'],
        ['icon' => 'fas fa-file-alt', 'color' => 'info', 'label' => 'Dokumen Saya', 'route' => 'candidate.documents'],
        ['icon' => 'fas fa-file-signature', 'color' => 'secondary', 'label' => 'Lamaran Saya', 'route' => 'candidate.applications'],
        ['icon' => 'fas fa-user-circle', 'color' => 'danger', 'label' => 'Profil Saya', 'route' => 'candidate.profile'],
    ];
    @endphp

    @foreach($menus as $menu)
    <div class="col-6 col-md-4 col-lg-2">
        <a href="{{ route($menu['route']) }}" class="card text-center text-decoration-none h-100 border-0 shadow-sm hover-shadow transition">
            <div class="card-body">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="{{ $menu['icon'] }} text-{{ $menu['color'] }} fs-3"></i>
                </div>
                <h6 class="card-title text-dark mb-0 small">{{ $menu['label'] }}</h6>
            </div>
        </a>
    </div>
    @endforeach
</div>

<!-- Quick Stats / Info -->
<div class="row g-4 mb-5">
    <!-- Informasi Penting -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Informasi Penting</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0 d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle me-2 fs-4"></i>
                    <div>
                        <strong>Lengkapi Profil:</strong> Lengkapi data diri dan dokumen Anda untuk meningkatkan peluang diterima kerja.
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Lamaran Aktif
                        <span class="badge bg-primary rounded-pill">{{ $activeApplications }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Undangan Wawancara
                        <span class="badge bg-secondary rounded-pill">{{ $interviewApplications }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Notifikasi Sistem
                        <span class="badge bg-danger rounded-pill">1</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Statistik Ringkas -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Statistik Ringkas</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-primary mb-0">{{ $totalApplications }}</h4>
                            <small class="text-muted">Total Lamaran</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-success mb-0">{{ $acceptedApplications }}</h4>
                            <small class="text-muted">Diterima</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-warning mb-0">{{ $processApplications }}</h4>
                            <small class="text-muted">Proses</small>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-muted small mb-2">Kelengkapan Profil</p>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="mt-2 text-end">
                        <small class="text-muted">75% Lengkap</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }

    .transition {
        transition: all .3s ease;
    }
</style>
@endsection
