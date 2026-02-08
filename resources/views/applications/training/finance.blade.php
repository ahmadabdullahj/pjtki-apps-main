@extends('layouts.landing')

@section('title', 'Keuangan Training')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu LPK
                    </div>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('training.programs') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.programs*') ? 'active' : '' }}">
                        <i class="fas fa-book me-2"></i> Program Pelatihan
                    </a>
                    <a href="{{ route('training.candidates.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.index') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Data Peserta
                    </a>
                    <a href="{{ route('training.candidates.training') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.training') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher me-2"></i> Progres Pelatihan
                    </a>
                    <a href="{{ route('training.candidates.flown') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.flown') ? 'active' : '' }}">
                        <i class="fas fa-plane me-2"></i> Peserta Lolos
                    </a>
                    <a href="{{ route('training.finance') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.finance') ? 'active' : '' }}">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('training.reports') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.reports') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <!-- Hero Section -->
        <div class="card border-0 shadow-sm mb-4 bg-primary text-white overflow-hidden position-relative">
            <div class="card-body p-5 position-relative z-10">
                <h1 class="display-6 fw-bold mb-3">Laporan Keuangan</h1>
                <p class="lead mb-4 text-white-50">
                    Pantau pendapatan pelatihan, biaya operasional, dan profitabilitas.
                </p>
                <div class="d-flex gap-2">
                    <div class="badge bg-white bg-opacity-10 backdrop-blur-sm px-3 py-2 rounded-pill d-flex align-items-center">
                        <i class="fas fa-wallet text-warning me-2"></i>
                        <span>Profit</span>
                    </div>
                    <div class="badge bg-white bg-opacity-10 backdrop-blur-sm px-3 py-2 rounded-pill d-flex align-items-center">
                        <i class="fas fa-chalkboard-teacher text-info me-2"></i>
                        <span>Operasional</span>
                    </div>
                </div>
            </div>
            <div class="position-absolute" style="right: -20px; bottom: -40px; opacity: 0.1;">
                <i class="fas fa-chart-pie" style="font-size: 200px;"></i>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Pendapatan -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-arrow-down fa-lg"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0 fw-bold">Pendapatan</p>
                            <h4 class="fw-bold mb-0">Rp 0</h4>
                            <small class="text-success fw-bold"><i class="fas fa-arrow-up"></i> 0% bulan ini</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Biaya Operasional -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-arrow-up fa-lg"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0 fw-bold">Pengeluaran</p>
                            <h4 class="fw-bold mb-0">Rp 0</h4>
                            <small class="text-danger fw-bold"><i class="fas fa-arrow-up"></i> 0% bulan ini</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Siswa -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-graduate fa-lg"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0 fw-bold">Siswa Aktif</p>
                            <h4 class="fw-bold mb-0">0</h4>
                            <small class="text-muted">Sedang pelatihan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Riwayat Transaksi</h5>
                <a href="#" class="text-primary fw-bold small text-decoration-none">
                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3">Tanggal</th>
                                <th class="py-3">Keterangan</th>
                                <th class="py-3">Tipe</th>
                                <th class="text-end py-3">Jumlah</th>
                                <th class="text-center pe-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-file-invoice-dollar text-muted fa-lg"></i>
                                        </div>
                                        <p class="mb-0">Belum ada data transaksi tersedia.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
