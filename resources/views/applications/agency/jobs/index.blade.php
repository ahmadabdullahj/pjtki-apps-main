@extends('layouts.landing')

@section('title', 'Lowongan Kerja Agency')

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
                    <a href="{{ route('agency.jobs.index') }}" class="list-group-item list-group-item-action py-3 active">
                        <i class="fas fa-briefcase me-2"></i> Lowongan Kerja
                    </a>
                    <a href="{{ route('agency.fees.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-tags me-2"></i> Fee Negara
                    </a>
                    <a href="{{ route('agency.countries.index') }}" class="list-group-item list-group-item-action py-3">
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
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-briefcase me-2"></i> Lowongan Kerja</h5>
                <a href="{{ route('agency.jobs.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="fas fa-plus me-2"></i> Buat Lowongan
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Posisi</th>
                                <th>Negara</th>
                                <th>Gaji</th>
                                <th>Kontrak</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jobs as $job)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $job->title }}</div>
                                    <small class="text-muted">{{ Str::limit($job->description, 50) }}</small>
                                </td>
                                <td>{{ $job->countryRef ? $job->countryRef->name : $job->country }}</td>
                                <td>Rp {{ number_format($job->salary, 0, ',', '.') }}</td>
                                <td><span class="badge bg-info text-dark">{{ $job->contract_type }}</span></td>
                                <td>
                                    @if(\Carbon\Carbon::parse($job->deadline)->isPast())
                                        <span class="badge bg-danger">Expired</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="#" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-briefcase fa-3x mb-3 d-block opacity-25"></i>
                                    Belum ada lowongan kerja.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $jobs->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
