@extends('layouts.app')

@section('title', 'Dashboard Agency')

@section('content')
<div class="page-header">
    <h1>Dashboard Agency Manager</h1>
    <p class="text-muted">Kelola Mitra Agensi & P3MI</p>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">{{ $total_agencies }}</h5>
                    <p class="card-text text-muted small">Total Agensi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success-light me-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">{{ $active_agencies }}</h5>
                    <p class="card-text text-muted small">Agensi Aktif</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info-light me-3">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">{{ $new_registrations }}</h5>
                    <p class="card-text text-muted small">Pendaftar Baru (7 Hari)</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning-light me-3">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">{{ $pending_verifications }}</h5>
                    <p class="card-text text-muted small">Butuh Verifikasi</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-container">
            <h5 class="mb-3">Manajemen Agensi</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('admin.agencies.index') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-list mb-3 d-block fs-3 text-primary"></i>
                            <h6>Daftar Agensi</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.agency.verification') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-user-check mb-3 d-block fs-3 text-warning"></i>
                            <h6>Verifikasi Agensi</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.agency.custom-verification') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-clipboard-check mb-3 d-block fs-3 text-info"></i>
                            <h6>Custom Verifikasi</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.agency.banned') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-ban mb-3 d-block fs-3 text-danger"></i>
                            <h6>Banned / Pembatasan</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.agency.countries') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-globe mb-3 d-block fs-3 text-success"></i>
                            <h6>Daftar Negara</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.agency.pricing') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-tags mb-3 d-block fs-3 text-secondary"></i>
                            <h6>Atur Harga</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.agency.requirements') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-tasks mb-3 d-block fs-3 text-dark"></i>
                            <h6>Custom Persyaratan</h6>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-container">
            <h5 class="mb-3">Statistik Pendaftaran</h5>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> Grafik pendaftaran agensi baru akan ditampilkan di sini.
            </div>
            {{-- Placeholder for chart --}}
            <div style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #aaa;">
                Chart Area
            </div>
        </div>
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-2px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    transition: all .2s;
}
</style>
@endsection
