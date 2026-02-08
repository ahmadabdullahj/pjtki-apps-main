@extends('layouts.landing')

@section('title', 'Laporan & Tracking Peserta')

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
        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-white-50">Total Peserta</h6>
                                <h3 class="mb-0 fw-bold">{{ number_format($stats['total']) }}</h3>
                            </div>
                            <i class="fas fa-users fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-white-50">Sedang Pelatihan</h6>
                                <h3 class="mb-0 fw-bold">{{ number_format($stats['active']) }}</h3>
                            </div>
                            <i class="fas fa-chalkboard-teacher fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-white-50">Lulus / Selesai</h6>
                                <h3 class="mb-0 fw-bold">{{ number_format($stats['passed']) }}</h3>
                            </div>
                            <i class="fas fa-graduation-cap fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-dark-50">Pendapatan</h6>
                                <h4 class="mb-0 fw-bold">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</h4>
                            </div>
                            <i class="fas fa-money-bill-wave fa-2x text-dark-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Tracking Peserta Terkini</h4>
                    <span class="badge bg-light text-dark border">20 Aktivitas Terakhir</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kandidat</th>
                                <th>Program</th>
                                <th>Status Terkini</th>
                                <th>Pembayaran</th>
                                <th>Update Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_enrollments as $enrollment)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-light text-primary me-2 d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; border-radius: 50%;">
                                            {{ strtoupper(substr($enrollment->candidate->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="fw-bold d-block">{{ $enrollment->candidate->name ?? 'N/A' }}</span>
                                            <small class="text-muted">{{ $enrollment->candidate->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $enrollment->training->title ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $badges = [
                                            'daftar_pelatihan' => ['warning', 'Daftar'],
                                            'proses' => ['info', 'Proses (ACC)'],
                                            'training' => ['primary', 'Sedang Training'],
                                            'lolos' => ['success', 'Lolos'],
                                            'tidak_lolos' => ['danger', 'Tidak Lolos'],
                                            'pending' => ['secondary', 'Pending'],
                                            'active' => ['info', 'Aktif'],
                                            'completed' => ['success', 'Selesai'],
                                            'dropped' => ['danger', 'Dropped']
                                        ];
                                        $status = $enrollment->status;
                                        $badge = $badges[$status] ?? ['secondary', $status];
                                    @endphp
                                    <span class="badge bg-{{ $badge[0] }}">{{ ucfirst($badge[1]) }}</span>
                                    @if($status == 'training')
                                        <div class="small mt-1 text-primary">Progres: {{ $enrollment->current_progress }}%</div>
                                    @endif
                                </td>
                                <td>
                                    @if($enrollment->payment_status == 'paid')
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i> Lunas</span>
                                    @elseif($enrollment->payment_status == 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @else
                                        <span class="badge bg-danger">Belum</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small text-muted">
                                        <i class="far fa-clock me-1"></i> {{ $enrollment->updated_at->diffForHumans() }}
                                    </div>
                                    <small class="text-muted d-block">{{ $enrollment->updated_at->format('d M Y H:i') }}</small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada aktivitas peserta terbaru.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
