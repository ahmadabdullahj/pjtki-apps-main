@extends('layouts.landing')

@section('title', 'Data Pelatihan Peserta')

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
                    <a href="{{ route('training.candidates.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.index') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Data Kandidat
                    </a>
                    <a href="{{ route('training.candidates.training') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.training') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher me-2"></i> Progres Pelatihan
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0">Progres Pelatihan Peserta</h4>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-2"></i> Filter Status
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Semua Status</a></li>
                    <li><a class="dropdown-item" href="#">Sedang Berjalan</a></li>
                    <li><a class="dropdown-item" href="#">Selesai</a></li>
                </ul>
            </div>
        </div>

        @if($enrollments->count() > 0)
        <div class="row g-4">
            @foreach($enrollments as $enrollment)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $enrollment->training->category ?? 'Umum' }}</span>
                            @php
                                $statusClass = match($enrollment->status) {
                                    'active' => 'success',
                                    'completed' => 'primary',
                                    'dropped' => 'danger',
                                    default => 'secondary'
                                };
                                $statusLabel = match($enrollment->status) {
                                    'active' => 'Sedang Berjalan',
                                    'completed' => 'Selesai',
                                    'dropped' => 'Dibatalkan',
                                    default => ucfirst($enrollment->status)
                                };
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>
                        <h5 class="card-title fw-bold mb-2">{{ $enrollment->training->title }}</h5>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-user me-1"></i> {{ $enrollment->candidate->name ?? 'Peserta' }}
                        </p>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Progres</span>
                                <span class="fw-bold">{{ $enrollment->current_progress }}%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $enrollment->current_progress }}%" aria-valuenow="{{ $enrollment->current_progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                             <a href="#" class="btn btn-outline-primary btn-sm">Detail Progres</a>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> Mulai: {{ $enrollment->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $enrollments->links() }}
        </div>
        @else
        <div class="alert alert-info">
            Belum ada peserta yang terdaftar dalam pelatihan.
        </div>
        @endif
    </div>
</div>
@endsection
