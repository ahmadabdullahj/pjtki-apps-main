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
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="alert alert-info border-0 shadow-sm rounded-3 mb-4">
                    <div class="d-flex">
                        <div class="me-3">
                            <i class="fas fa-lightbulb fa-2x text-info"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-info mb-1">Tips: Maksimalkan Jangkauan Program Anda</h6>
                            <p class="mb-0 small text-muted">
                                Sistem kami secara otomatis merekomendasikan program pelatihan kepada kandidat yang relevan. 
                                Pastikan <strong>Judul</strong>, <strong>Deskripsi</strong>, dan <strong>Kategori</strong> program Anda mengandung kata kunci skill yang banyak dicari (contoh: "Las", "Bahasa Inggris", "Perawat") agar muncul di rekomendasi kandidat.
                            </p>
                        </div>
                    </div>
                </div>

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
                                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($training->description, 50) }}</small>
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
                                            <li><a class="dropdown-item" href="{{ route('training.programs.edit', $training->id) }}"><i class="fas fa-edit me-2 text-warning"></i> Edit Program</a></li>
                                            <li>
                                                <a class="dropdown-item {{ empty($training->link) ? 'disabled' : '' }}" href="{{ $training->link ?? '#' }}" target="_blank">
                                                    <i class="fas fa-link me-2 text-success"></i> Link Pelatihan
                                                </a>
                                            </li>
                                            <li><a class="dropdown-item" href="{{ route('trainings.show', $training->id) }}" target="_blank"><i class="fas fa-external-link-alt me-2 text-info"></i> Lihat di Halaman Publik</a></li>
                                            <li><a class="dropdown-item" href="{{ route('trainings.show', $training->id) }}" target="_blank"><i class="fas fa-share-alt me-2 text-primary"></i> Bagikan Presentasi</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('training.programs.destroy', $training->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus program ini?')">
                                                        <i class="fas fa-trash-alt me-2"></i> Hapus
                                                    </button>
                                                </form>
                                            </li>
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
