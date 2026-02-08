@extends('layouts.landing')

@section('title', 'Negara Tujuan Penerbangan')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu Agency
                    </div>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('agency.candidates.index') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-users me-2"></i> Data Kandidat</span>
                            <span class="badge bg-primary rounded-pill">{{ $stats['process'] ?? 0 }}</span>
                        </span>
                    </a>
                    <a href="{{ route('agency.candidates.training') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-graduation-cap me-2"></i> Proses Pelatihan</span>
                            <span class="badge bg-info rounded-pill">{{ $stats['training'] ?? 0 }}</span>
                        </span>
                    </a>
                    <a href="{{ route('agency.candidates.flown') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-plane me-2"></i> Sudah Terbang</span>
                            <span class="badge bg-success rounded-pill">{{ $stats['flown'] ?? 0 }}</span>
                        </span>
                    </a>
                    
                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Manajemen
                    </div>
                    <a href="{{ route('agency.jobs.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-briefcase me-2"></i> Lowongan Kerja
                    </a>
                    <a href="{{ route('agency.fees.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-tags me-2"></i> Fee Negara
                    </a>
                    <a href="{{ route('agency.countries.index') }}" class="list-group-item list-group-item-action py-3 active">
                        <i class="fas fa-globe-asia me-2"></i> Negara Tujuan
                    </a>

                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Keuangan & Laporan
                    </div>
                    <a href="{{ route('agency.finance') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('agency.reports') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-globe-asia me-2"></i> Daftar Negara Tujuan Penerbangan</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    @forelse($countries as $country)
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                            <div class="card-body text-center p-4">
                                <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <span class="display-6">{{ substr($country->name, 0, 2) }}</span>
                                </div>
                                <h5 class="card-title fw-bold text-primary mb-1">{{ $country->name }}</h5>
                                <p class="card-text text-muted small">Tujuan Penerbangan</p>
                            </div>
                            <div class="card-footer bg-white border-0 text-center pb-4">
                                <span class="badge bg-success rounded-pill px-3">Available</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-globe-americas fa-3x text-muted mb-3 opacity-25"></i>
                            <p class="text-muted">Belum ada data negara tujuan.</p>
                        </div>
                    </div>
                    @endforelse
                </div>

                <div class="d-flex justify-content-center mt-5">
                    {{ $countries->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
