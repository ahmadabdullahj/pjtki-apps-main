@extends('layouts.landing')

@section('title', 'Data Kandidat')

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
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Data Kandidat</h4>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> Halaman ini sedang dalam pembaruan tampilan.
                </div>
                <!-- Table Placeholder -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kandidat</th>
                                <th>Program Pelatihan</th>
                                <th>Status</th>
                                <th>Progres</th>
                                <th>Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($candidates as $enrollment)
                            <tr>
                                <td>{{ $loop->iteration + ($candidates->currentPage() - 1) * $candidates->perPage() }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary text-white me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 50%;">
                                            {{ strtoupper(substr($enrollment->candidate->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold">{{ $enrollment->candidate->name ?? 'N/A' }}</h6>
                                            <small class="text-muted">{{ $enrollment->candidate->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold">{{ $enrollment->training->title ?? 'N/A' }}</h6>
                                    <div class="small text-muted mt-1">
                                        <i class="fas fa-layer-group me-1"></i> {{ isset($enrollment->training->level) ? 'Level ' . $enrollment->training->level : '-' }}
                                        <span class="mx-1">•</span>
                                        <i class="fas fa-laptop-house me-1"></i> {{ ucfirst($enrollment->training->method ?? '-') }}
                                        <span class="mx-1">•</span>
                                        <i class="far fa-clock me-1"></i> {{ $enrollment->training->duration ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    @if($enrollment->status == 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif($enrollment->status == 'completed')
                                        <span class="badge bg-primary">Selesai</span>
                                    @elseif($enrollment->status == 'dropped')
                                        <span class="badge bg-danger">Dropped</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($enrollment->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="progress" style="height: 5px; width: 100px;">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $enrollment->current_progress ?? 0 }}%" aria-valuenow="{{ $enrollment->current_progress ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <small class="text-muted">{{ $enrollment->current_progress ?? 0 }}%</small>
                                </td>
                                <td>
                                    @if($enrollment->payment_status == 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($enrollment->payment_status == 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @else
                                        <span class="badge bg-danger">Belum Lunas</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada kandidat yang mengikuti pelatihan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $candidates->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
