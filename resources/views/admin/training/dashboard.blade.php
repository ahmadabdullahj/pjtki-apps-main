@extends('layouts.app')

@section('title', 'Dashboard Training')

@section('content')
<div class="page-header">
    <h1>Dashboard Training Manager</h1>
    <p class="text-muted">Kelola Mitra LPK & Program Pelatihan</p>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-purple-light me-3">
                    <i class="fas fa-school"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">{{ $total_lpks }}</h5>
                    <p class="card-text text-muted small">Total Mitra LPK</p>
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
                    <h5 class="card-title mb-0">{{ $active_lpks }}</h5>
                    <p class="card-text text-muted small">LPK Terverifikasi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info-light me-3">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">{{ $total_programs }}</h5>
                    <p class="card-text text-muted small">Program Pelatihan</p>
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
                    <p class="card-text text-muted small">Pending Verifikasi</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-container">
            <h5 class="mb-4">Divisi Management</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-users-cog fs-3 text-primary mb-3"></i>
                            <h6>Management User Pelatihan</h6>
                            <a href="{{ route('admin.training.list') }}" class="btn btn-sm btn-outline-primary mt-2">Kelola LPK</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-user fs-3 text-secondary mb-3"></i>
                            <h6>Management User</h6>
                            <a href="{{ route('admin.training.users') }}" class="btn btn-sm btn-outline-secondary mt-2">Kelola User</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-exchange-alt fs-3 text-success mb-3"></i>
                            <h6>Management Valuta Asing</h6>
                            <a href="{{ route('admin.training.valuta') }}" class="btn btn-sm btn-outline-success mt-2">Kelola Kurs</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-alt fs-3 text-warning mb-3"></i>
                            <h6>Management Administrasi</h6>
                            <a href="{{ route('admin.training.admin') }}" class="btn btn-sm btn-outline-warning mt-2">Kelola Dokumen</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body text-center">
                            <i class="fab fa-instagram fs-3 text-danger mb-3"></i>
                            <h6>Management Sosmed</h6>
                            <a href="{{ route('admin.training.sosmed') }}" class="btn btn-sm btn-outline-danger mt-2">Kelola Konten</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-bullhorn fs-3 text-info mb-3"></i>
                            <h6>Digital Marketing</h6>
                            <a href="{{ route('admin.training.digital-marketing') }}" class="btn btn-sm btn-outline-info mt-2">Kelola Iklan</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-laptop-code fs-3 text-dark mb-3"></i>
                            <h6>Management IT</h6>
                            <a href="{{ route('admin.training.it') }}" class="btn btn-sm btn-outline-dark mt-2">Kelola Sistem</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-truck fs-3 text-secondary mb-3"></i>
                            <h6>Management Logistik</h6>
                            <a href="{{ route('admin.training.logistik') }}" class="btn btn-sm btn-outline-secondary mt-2">Kelola Aset</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-container">
            <h5 class="mb-3">Quick Links</h5>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.training.verification') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    Verifikasi LPK Baru
                    <span class="badge bg-warning rounded-pill">{{ $pending_verifications }}</span>
                </a>
                <a href="{{ route('admin.training.curriculum') }}" class="list-group-item list-group-item-action">
                    Kelola Kurikulum & Program
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    Laporan Kinerja LPK
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
