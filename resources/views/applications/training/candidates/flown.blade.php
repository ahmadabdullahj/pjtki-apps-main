@extends('layouts.landing')

@section('title', 'Kandidat Terbang')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <a href="{{ route('mitra.dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('training.candidates.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.*') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Data Kandidat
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
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Kandidat Terbang</h4>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> Halaman ini sedang dalam pembaruan tampilan.
                </div>
                <!-- Table Placeholder -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Data</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data tersedia.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
