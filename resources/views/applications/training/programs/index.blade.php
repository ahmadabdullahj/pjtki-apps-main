@extends('layouts.landing')

@section('title', 'Kelola Program Pelatihan')

@section('content')
<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu LPK
                    </div>
                    <a href="{{ route('training.programs') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('training.programs*') ? 'active' : '' }}">
                        <i class="fas fa-book me-3 text-primary {{ request()->routeIs('training.programs*') ? 'text-white' : '' }}"></i>
                        Program Pelatihan
                    </a>
                    <a href="{{ route('training.candidates.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('training.candidates.index') ? 'active' : '' }}">
                        <i class="fas fa-users me-3 text-info {{ request()->routeIs('training.candidates.index') ? 'text-white' : '' }}"></i>
                        Data Peserta
                    </a>
                    <a href="{{ route('training.candidates.training') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('training.candidates.training') ? 'active' : '' }}">
                        <i class="fas fa-user-cog me-3 text-warning {{ request()->routeIs('training.candidates.training') ? 'text-white' : '' }}"></i>
                        Peserta Proses
                    </a>
                    <a href="{{ route('training.candidates.flown') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('training.candidates.flown') ? 'active' : '' }}">
                        <i class="fas fa-plane me-3 text-success {{ request()->routeIs('training.candidates.flown') ? 'text-white' : '' }}"></i>
                        Peserta Lolos
                    </a>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action d-flex align-items-center text-danger">
                        <i class="fas fa-arrow-left me-3"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-book me-2"></i> Program Pelatihan Saya</h5>
                <a href="{{ route('training.programs.create') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i> Tambah Program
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
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="border-0 ps-4 rounded-start">Program</th>
                                <th class="border-0">Kategori</th>
                                <th class="border-0">Biaya</th>
                                <th class="border-0">Durasi</th>
                                <th class="border-0">Level</th>
                                <th class="border-0 text-end rounded-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($trainings as $training)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3 text-primary">
                                            <i class="fas fa-graduation-cap fa-lg"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $training->title }}</h6>
                                            <small class="text-muted">{{ Str::limit($training->description, 50) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-info bg-opacity-10 text-info">{{ $training->category }}</span></td>
                                <td class="fw-bold text-success">Rp {{ number_format($training->fee, 0, ',', '.') }}</td>
                                <td>{{ $training->duration }}</td>
                                <td>
                                    @for($i = 0; $i < $training->level; $i++)
                                        <i class="fas fa-star text-warning small"></i>
                                    @endfor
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
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/gray/question-mark.svg" alt="Empty" style="width: 120px; opacity: 0.5;">
                                    <p class="text-muted mt-3">Belum ada program pelatihan.</p>
                                    <a href="{{ route('training.programs.create') }}" class="btn btn-sm btn-outline-primary rounded-pill mt-2">Buat Program Baru</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $trainings->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
