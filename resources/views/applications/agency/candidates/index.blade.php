@extends('layouts.landing')

@section('title', 'Data Kandidat Agency')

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
                    <a href="{{ route('mitra.dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('agency.candidates.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.candidates.*') ? 'active' : '' }}">
                        <i class="fas fa-users me-2 text-primary"></i> Data Kandidat
                    </a>
                    <a href="{{ route('agency.candidates.training') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.candidates.training') ? 'active' : '' }}">
                        <i class="fas fa-graduation-cap me-2"></i> Proses Pelatihan
                    </a>
                    <a href="{{ route('agency.candidates.flown') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.candidates.flown') ? 'active' : '' }}">
                        <i class="fas fa-plane me-2"></i> Sudah Terbang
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
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-users me-2"></i> Data Kandidat Agency</h5>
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
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="border-0 ps-4 rounded-start">Kandidat</th>
                                <th class="border-0">Pekerjaan</th>
                                <th class="border-0">Negara</th>
                                <th class="border-0">Tanggal Daftar</th>
                                <th class="border-0">Status</th>
                                <th class="border-0 text-end rounded-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($candidates as $application)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-2 me-3 text-primary d-flex align-items-center justify-center" style="width: 40px; height: 40px;">
                                            @if(optional($application->candidate)->avatar)
                                                <img src="{{ asset('storage/' . $application->candidate->avatar) }}" alt="Avatar" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <i class="fas fa-user"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ optional($application->candidate)->name ?? 'User Deleted' }}</h6>
                                            <small class="text-muted">ID: #{{ optional($application->candidate)->id ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ optional($application->job)->title ?? 'Job Deleted' }}</td>
                                <td>
                                    <span class="d-flex align-items-center">
                                        <i class="fas fa-flag me-2 text-muted"></i> {{ optional($application->job)->countryRef->name ?? optional($application->job)->country ?? '-' }}
                                    </span>
                                </td>
                                <td>{{ $application->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v text-muted"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-eye me-2 text-info"></i> Detail</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2 text-warning"></i> Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash-alt me-2"></i> Hapus</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <img src="{{ asset('assets/images/empty.svg') }}" alt="No Data" class="mb-3" style="height: 100px; opacity: 0.5;">
                                    <p class="mb-0">Belum ada data kandidat tersedia.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $candidates->links() }} 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
