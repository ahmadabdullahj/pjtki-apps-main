@extends('layouts.landing')

@section('title', 'Peserta Training')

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
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Peserta Training</h4>
                    <span class="badge bg-primary rounded-pill">{{ $enrollments->total() }} Peserta</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tgl Mulai</th>
                                <th>Nama Peserta</th>
                                <th>Program & LPK</th>
                                <th>Status</th>
                                <th>Potensi Fee</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enrollments as $enrollment)
                            <tr>
                                <td class="ps-4">{{ $enrollment->schedule_date ? $enrollment->schedule_date->format('d M Y') : '-' }}</td>
                                <td>
                                    <div class="fw-bold">{{ $enrollment->candidate->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $enrollment->candidate->email ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $enrollment->training->title ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $enrollment->training->trainingCenter->institution_name ?? 'LPK Partner' }}</small>
                                </td>
                                <td>
                                    @php
                                        $badges = [
                                            'daftar_pelatihan' => ['warning', 'Daftar'],
                                            'proses' => ['info', 'Proses'],
                                            'training' => ['primary', 'Training'],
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
                                        <div class="small mt-1 text-primary">{{ $enrollment->current_progress }}%</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-success fw-bold">Rp 150.000</span>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-success text-white" title="Klaim Fee">
                                        <i class="fas fa-hand-holding-usd me-1"></i> Klaim
                                    </button>
                                    <a href="#" class="btn btn-sm btn-outline-primary ms-1" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-user-graduate fs-1 mb-3 d-block opacity-25"></i>
                                    Belum ada peserta training.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($enrollments instanceof \Illuminate\Pagination\LengthAwarePaginator && $enrollments->hasPages())
                <div class="mt-4">
                    {{ $enrollments->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
