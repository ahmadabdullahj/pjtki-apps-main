@extends('layouts.landing')

@section('title', 'Laporan & Tracking Peserta')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    
                    <div class="list-group-item py-3 bg-light fw-bold">
                        <i class="fas fa-users me-2"></i> Data Kandidat
                    </div>
                    <a href="{{ route('sales.candidates.index') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.index') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <small>Peserta Masuk</small>
                        <span class="badge bg-primary rounded-pill">{{ $sales_stats['verifikasi'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('sales.candidates.training') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.training') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <small>Peserta Training</small>
                        <span class="badge bg-warning text-dark rounded-pill">{{ $sales_stats['training'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('sales.candidates.flown') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.flown') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <small>Peserta Terbang</small>
                        <span class="badge bg-success rounded-pill">{{ $sales_stats['flown'] ?? 0 }}</span>
                    </a>

                    <a href="{{ route('sales.finance') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.finance') ? 'active' : '' }}">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('sales.reports') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.reports') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                    <a href="{{ route('sales.vouchers') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.vouchers') ? 'active' : '' }}">
                        <i class="fas fa-ticket-alt me-2"></i> Voucher & Referral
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
                                <h6 class="mb-0 text-white-50">Total Kandidat</h6>
                                <h3 class="mb-0 fw-bold">{{ number_format($total_participants) }}</h3>
                            </div>
                            <i class="fas fa-users fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-dark-50">Sedang Training</h6>
                                <h3 class="mb-0 fw-bold">{{ number_format($status_stats['training']) }}</h3>
                            </div>
                            <i class="fas fa-chalkboard-teacher fa-2x text-dark-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-white-50">Sudah Terbang</h6>
                                <h3 class="mb-0 fw-bold">{{ number_format($status_stats['flown']) }}</h3>
                            </div>
                            <i class="fas fa-plane-departure fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-white-50">Est. Komisi</h6>
                                <h4 class="mb-0 fw-bold">Rp {{ number_format($revenue, 0, ',', '.') }}</h4>
                            </div>
                            <i class="fas fa-money-bill-wave fa-2x text-white-50"></i>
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
                                <th>Tahapan</th>
                                <th>Detail Status</th>
                                <th>Update Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_participants as $participant)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-light text-primary me-2 d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; border-radius: 50%;">
                                            {{ strtoupper(substr($participant->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="fw-bold d-block">{{ $participant->name ?? 'N/A' }}</span>
                                            <small class="text-muted">{{ $participant->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusBadges = [
                                            'register' => ['secondary', 'Register'],
                                            'verifikasi' => ['info', 'Verifikasi'],
                                            'training' => ['primary', 'Training'],
                                            'flown' => ['success', 'Terbang'],
                                            'pending' => ['warning', 'Pending'],
                                            'rejected' => ['danger', 'Ditolak'],
                                        ];
                                        $status = $participant->status;
                                        $badge = $statusBadges[$status] ?? ['light', $status];
                                    @endphp
                                    <span class="badge bg-{{ $badge[0] }}">{{ ucfirst($badge[1]) }}</span>
                                </td>
                                <td>
                                    @if($participant->status == 'training')
                                        @php
                                            // Get latest enrollment
                                            $enrollment = $participant->trainingEnrollments->sortByDesc('created_at')->first();
                                        @endphp
                                        @if($enrollment)
                                            <div class="fw-semibold text-primary">{{ $enrollment->training->title ?? 'Pelatihan' }}</div>
                                            <div class="progress mt-1" style="height: 5px; width: 100px;">
                                                <div class="progress-bar" role="progressbar" style="width: {{ $enrollment->current_progress ?? 0 }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ $enrollment->current_progress ?? 0 }}% Selesai</small>
                                        @else
                                            <small class="text-muted">Menunggu enrollment...</small>
                                        @endif
                                    @elseif($participant->status == 'flown')
                                        <div class="text-success"><i class="fas fa-plane me-1"></i> Berangkat</div>
                                        <small class="text-muted">{{ $participant->flight_date ? $participant->flight_date->format('d M Y') : '-' }}</small>
                                    @elseif($participant->status == 'verifikasi')
                                        <div class="text-info"><i class="fas fa-check-circle me-1"></i> Dokumen Lengkap</div>
                                        <small class="text-muted">Menunggu jadwal training</small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="small text-muted">
                                        <i class="far fa-clock me-1"></i> {{ $participant->updated_at->diffForHumans() }}
                                    </div>
                                    <small class="text-muted d-block">{{ $participant->updated_at->format('d M Y H:i') }}</small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas peserta terbaru.</td>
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