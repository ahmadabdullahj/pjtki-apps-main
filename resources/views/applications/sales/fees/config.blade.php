@extends('layouts.landing')

@section('title', 'Pengaturan Fee Mitra')

@section('content')
<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu Sales
                    </div>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('mitra.profile') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-user-tie me-3 text-info"></i>
                        Profil Sales
                    </a>
                    <a href="{{ route('sales.documents') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-folder-open me-3 text-warning"></i>
                        Dokumen Sales
                    </a>
                    <a href="{{ route('sales.candidates.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-users me-3 text-secondary"></i>
                        Data Kandidat
                    </a>
                    <!-- New Menu Item -->
                    <a href="{{ route('sales.fees.config') }}" class="list-group-item list-group-item-action d-flex align-items-center active">
                        <i class="fas fa-hand-holding-usd me-3 text-white"></i>
                        Atur Fee Mitra
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <form action="{{ route('sales.fees.config.store') }}" method="POST">
            @csrf
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Global Defaults Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-sliders-h me-2"></i> Default Fee per Role</h5>
                    <small class="text-muted">Fee ini akan berlaku untuk mitra yang tidak memiliki pengaturan spesifik.</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Mitra Agency</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="role_fees[agency_partner]" class="form-control" 
                                    value="{{ $roleConfigs['agency_partner'] ?? 0 }}" min="0">
                            </div>
                            <div class="form-text">Fee default untuk Mitra Agency</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Mitra Sales (Sub)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="role_fees[sales_partner]" class="form-control" 
                                    value="{{ $roleConfigs['sales_partner'] ?? 0 }}" min="0">
                            </div>
                            <div class="form-text">Fee default untuk Mitra Sales bawahan</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Mitra Training</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="role_fees[training_partner]" class="form-control" 
                                    value="{{ $roleConfigs['training_partner'] ?? 0 }}" min="0">
                            </div>
                            <div class="form-text">Fee default untuk Mitra Training</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Specific User Overrides Card -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-users-cog me-2"></i> Fee Spesifik Mitra</h5>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-save me-2"></i> Simpan Perubahan
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4">Nama Mitra</th>
                                    <th>Role</th>
                                    <th>Email / Kontak</th>
                                    <th style="width: 250px;">Custom Fee (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($downlines as $partner)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                {{ substr($partner->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0 text-dark">{{ $partner->name }}</h6>
                                                <small class="text-muted">ID: {{ $partner->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($partner->role == 'agency_partner')
                                            <span class="badge bg-info bg-opacity-10 text-info">Agency</span>
                                        @elseif($partner->role == 'sales_partner')
                                            <span class="badge bg-warning bg-opacity-10 text-warning">Sales</span>
                                        @elseif($partner->role == 'training_partner')
                                            <span class="badge bg-success bg-opacity-10 text-success">Training</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $partner->role }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">{{ $partner->email }}</div>
                                        <div class="small text-muted">{{ $partner->phone ?? '-' }}</div>
                                    </td>
                                    <td class="pe-4">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="user_fees[{{ $partner->id }}]" class="form-control" 
                                                value="{{ $partner->custom_fee }}" placeholder="Default">
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fas fa-user-friends fa-3x mb-3 d-block opacity-25"></i>
                                        Belum ada mitra yang bergabung menggunakan kode referral Anda.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3">
                    {{ $downlines->links() }}
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
