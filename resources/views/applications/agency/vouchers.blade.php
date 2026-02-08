@extends('layouts.landing')

@section('title', 'Voucher & Diskon')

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
                    <a href="{{ route('agency.candidates.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.candidates.*') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Data Kandidat
                    </a>
                    <a href="{{ route('agency.finance') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.finance') ? 'active' : '' }}">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('agency.reports') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.reports') ? 'active' : '' }}">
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
                <h4 class="fw-bold mb-4">Voucher & Diskon</h4>
                
                <!-- My Vouchers Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="fw-bold mb-0"><i class="fas fa-ticket-alt me-2"></i> Voucher Saya</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Nilai Voucher</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($myVouchers ?? [] as $voucher)
                                    <tr>
                                        <td class="ps-4">{{ $voucher->created_at->format('d M Y') }}</td>
                                        <td>{{ $voucher->description }}</td>
                                        <td class="fw-bold text-success">Rp {{ number_format($voucher->amount) }}</td>
                                        <td>
                                            @if($voucher->status == 'approved')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($voucher->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Anda belum memiliki voucher.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
