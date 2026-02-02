@extends('layouts.landing')

@section('title', 'Kandidat Training')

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
                    <a href="{{ route('sales.candidates.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.candidates.index') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Data Kandidat
                    </a>
                    <a href="{{ route('sales.candidates.training') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.candidates.training') ? 'active' : '' }}">
                        <i class="fas fa-graduation-cap me-2"></i> Kandidat Training
                    </a>
                    <a href="{{ route('sales.finance') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.finance') ? 'active' : '' }}">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('sales.reports') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.reports') ? 'active' : '' }}">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Kandidat Training</h4>
                    <span class="badge bg-primary rounded-pill">{{ $enrollments->total() }} Peserta</span>
                </div>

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
                                <th>No</th>
                                <th>Kandidat</th>
                                <th>Program Pelatihan</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enrollments as $key => $enrollment)
                            <tr>
                                <td>{{ $enrollments->firstItem() + $key }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($enrollment->candidate->avatar)
                                            <img src="{{ asset('storage/' . $enrollment->candidate->avatar) }}" alt="" class="rounded-circle me-2" width="32" height="32">
                                        @else
                                            <div class="bg-light rounded-circle p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="fas fa-user text-secondary"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ $enrollment->candidate->name ?? 'N/A' }}</div>
                                            <div class="small text-muted">{{ $enrollment->candidate->email ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary">{{ $enrollment->training->title ?? 'N/A' }}</div>
                                    <div class="small text-muted">
                                        <i class="fas fa-building me-1"></i> 
                                        {{ $enrollment->training->trainingCenter->institution_name ?? 'LPK Tidak Diketahui' }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match($enrollment->status) {
                                            'active' => 'success',
                                            'pending' => 'warning',
                                            'completed' => 'primary',
                                            'rejected' => 'danger',
                                            default => 'secondary'
                                        };
                                        
                                        $paymentClass = match($enrollment->payment_status) {
                                            'paid' => 'success',
                                            'pending' => 'warning',
                                            'failed' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }} mb-1">{{ ucfirst($enrollment->status) }}</span>
                                    <div class="small mt-1">
                                        <i class="fas fa-money-bill-wave me-1 text-muted"></i>
                                        <span class="text-{{ $paymentClass }} fw-bold">{{ ucfirst($enrollment->payment_status) }}</span>
                                    </div>
                                </td>
                                <td style="width: 150px;">
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                            <div class="progress-bar bg-info" role="progressbar" 
                                                style="width: {{ $enrollment->current_progress }}%;" 
                                                aria-valuenow="{{ $enrollment->current_progress }}" 
                                                aria-valuemin="0" 
                                                aria-valuemax="100"></div>
                                        </div>
                                        <span class="small fw-bold">{{ $enrollment->current_progress }}%</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-primary" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-success" title="Hubungi">
                                            <i class="fab fa-whatsapp"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-user-graduate fa-3x mb-3 opacity-50"></i>
                                        <p class="mb-0">Belum ada kandidat yang mengikuti pelatihan.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $enrollments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
