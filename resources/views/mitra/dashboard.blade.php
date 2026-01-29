@extends('layouts.landing')

@section('title', 'Dashboard Mitra')

@section('content')
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden text-white" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                <div class="card-body p-4 p-md-5 position-relative z-1">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
                            <p class="mb-0 text-light opacity-75">
                                @if(Auth::user()->role == 'agency_partner')
                                    Mitra Agensi Resmi PJTKI
                                @elseif(Auth::user()->role == 'training_partner')
                                    Mitra Lembaga Pelatihan Kerja
                                @elseif(Auth::user()->role == 'sales')
                                    Sales Executive PJTKI
                                @elseif(Auth::user()->role == 'candidate')
                                    Kandidat Pekerja Migran Indonesia
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <span class="badge bg-light text-primary rounded-pill px-3 py-2 fw-bold fs-6">
                                <i class="fas fa-circle me-1 small text-success"></i> Status: Aktif
                            </span>
                        </div>
                    </div>
                    <i class="fas fa-chart-line position-absolute text-white opacity-10" style="font-size: 10rem; right: -2rem; bottom: -3rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Grid -->
    <h4 class="fw-bold mb-3 text-secondary">Menu Utama</h4>
    <div class="row g-4 mb-5">
        @php
            $menus = [];
            
            if(Auth::user()->role == 'agency_partner') {
                $menus = [
                    ['icon' => 'fas fa-plus-circle', 'color' => 'primary', 'label' => 'Tambah Lowongan', 'route' => '#'], 
                    ['icon' => 'fas fa-briefcase', 'color' => 'success', 'label' => 'Kelola Lowongan', 'route' => 'jobs.index'],
                    ['icon' => 'fas fa-users', 'color' => 'info', 'label' => 'Kandidat Pelamar', 'route' => '#'],
                    ['icon' => 'fas fa-file-contract', 'color' => 'warning', 'label' => 'Proses Visa', 'route' => '#'],
                    ['icon' => 'fas fa-building', 'color' => 'secondary', 'label' => 'Profil Agensi', 'route' => 'mitra.profile'],
                    ['icon' => 'fas fa-wallet', 'color' => 'danger', 'label' => 'Keuangan', 'route' => '#'],
                ];
            } elseif(Auth::user()->role == 'training_partner') {
                $menus = [
                    ['icon' => 'fas fa-plus-circle', 'color' => 'primary', 'label' => 'Tambah Pelatihan', 'route' => '#'],
                    ['icon' => 'fas fa-graduation-cap', 'color' => 'success', 'label' => 'Kelola Program', 'route' => 'trainings.index'],
                    ['icon' => 'fas fa-user-graduate', 'color' => 'info', 'label' => 'Data Peserta', 'route' => '#'],
                    ['icon' => 'fas fa-certificate', 'color' => 'warning', 'label' => 'Sertifikasi', 'route' => '#'],
                    ['icon' => 'fas fa-school', 'color' => 'secondary', 'label' => 'Profil LPK', 'route' => 'mitra.profile'],
                    ['icon' => 'fas fa-wallet', 'color' => 'danger', 'label' => 'Keuangan', 'route' => '#'],
                ];
            } elseif(Auth::user()->role == 'sales') {
                $menus = [
                    ['icon' => 'fas fa-user-plus', 'color' => 'primary', 'label' => 'Rekrut Mitra', 'route' => 'register.mitra'],
                    ['icon' => 'fas fa-ticket-alt', 'color' => 'success', 'label' => 'Kelola Voucher', 'route' => '#'],
                    ['icon' => 'fas fa-users', 'color' => 'info', 'label' => 'Data Mitra', 'route' => '#'],
                    ['icon' => 'fas fa-bullhorn', 'color' => 'warning', 'label' => 'Promosi', 'route' => '#'],
                    ['icon' => 'fas fa-chart-pie', 'color' => 'secondary', 'label' => 'Laporan Sales', 'route' => '#'],
                    ['icon' => 'fas fa-wallet', 'color' => 'danger', 'label' => 'Komisi Saya', 'route' => '#'],
                ];
            } elseif(Auth::user()->role == 'candidate') {
                $menus = [
                    ['icon' => 'fas fa-briefcase', 'color' => 'primary', 'label' => 'Lowongan Kerja', 'route' => 'jobs.index'],
                    ['icon' => 'fas fa-user-tie', 'color' => 'success', 'label' => 'Job Mandiri', 'route' => 'jobs.independent.index'],
                    ['icon' => 'fas fa-graduation-cap', 'color' => 'warning', 'label' => 'Pelatihan Saya', 'route' => 'trainings.index'],
                    ['icon' => 'fas fa-file-alt', 'color' => 'info', 'label' => 'Dokumen Saya', 'route' => 'documents.index'],
                    ['icon' => 'fas fa-file-signature', 'color' => 'secondary', 'label' => 'Lamaran Saya', 'route' => 'applications.index'],
                    ['icon' => 'fas fa-user-circle', 'color' => 'danger', 'label' => 'Profil Saya', 'route' => 'profile'],
                ];
            }
        @endphp

        @foreach($menus as $menu)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ $menu['route'] == '#' ? '#' : route($menu['route']) }}" class="card text-center text-decoration-none h-100 border-0 shadow-sm hover-shadow transition">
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
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Informasi Penting</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info border-0 d-flex align-items-center" role="alert">
                        <i class="fas fa-info-circle me-2 fs-4"></i>
                        <div>
                            <strong>Verifikasi Dokumen:</strong> Pastikan dokumen legalitas perusahaan Anda selalu up-to-date untuk menghindari pembekuan akun.
                        </div>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Pesan Masuk
                            <span class="badge bg-primary rounded-pill">3</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Jadwal Meeting
                            <span class="badge bg-secondary rounded-pill">0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Notifikasi Sistem
                            <span class="badge bg-danger rounded-pill">1</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Statistik Ringkas</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded-3">
                                <h4 class="fw-bold text-primary mb-0">0</h4>
                                <small class="text-muted">Total Transaksi</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded-3">
                                <h4 class="fw-bold text-success mb-0">0</h4>
                                <small class="text-muted">Sukses</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded-3">
                                <h4 class="fw-bold text-warning mb-0">0</h4>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-muted small mb-2">Progress Target Bulanan</p>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .transition {
            transition: all .3s ease;
        }
    </style>
@endsection
