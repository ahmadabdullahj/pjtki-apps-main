@extends('layouts.app')

@section('title', 'Kelola Pelatihan')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Kelola Pelatihan</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Trainings</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('admin.trainings.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Tambah Pelatihan</a>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3"><i class="fas fa-graduation-cap"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['total'] }}</h5>
                    <p class="card-text text-muted small">Total Pelatihan</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success-light me-3"><i class="fas fa-check-circle"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['active'] }}</h5>
                    <p class="card-text text-muted small">Aktif</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info-light me-3"><i class="fas fa-calendar-alt"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['upcoming'] }}</h5>
                    <p class="card-text text-muted small">Akan Datang</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card secondary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-secondary-light me-3"><i class="fas fa-history"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['completed'] }}</h5>
                    <p class="card-text text-muted small">Selesai</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TABLE --}}
<div class="card-container">
    <div class="table-container">
        <div class="table-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Pelatihan</h5>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.trainings.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Pelatihan..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Judul Pelatihan</th>
                        <th>LPK / Penyelenggara</th>
                        <th>Kategori</th>
                        <th>Biaya</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trainings as $training)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $training->title }}</div>
                            <small class="text-muted">{{ Str::limit($training->description, 50) }}</small>
                        </td>
                        <td>{{ $training->trainingCenter->institution_name ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $training->category }}</span></td>
                        <td>Rp {{ number_format($training->fee, 0, ',', '.') }}</td>
                        <td>
                            <div>{{ $training->start_date ? $training->start_date->format('d M Y') : '-' }}</div>
                            <small class="text-muted">{{ $training->duration }}</small>
                        </td>
                        <td>
                            @if($training->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <button class="dropdown-item details-toggle" 
                                            data-id="{{ $training->id }}">
                                            <i class="fas fa-eye me-2"></i> Detail
                                        </button>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('admin.trainings.edit', $training->id) }}"><i class="fas fa-edit me-2"></i> Edit</a></li>
                                    <li>
                                        <a class="dropdown-item {{ empty($training->link) ? 'disabled' : '' }}" href="{{ $training->link ?? '#' }}" target="_blank">
                                            <i class="fas fa-link me-2"></i> Link Pelatihan
                                        </a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('trainings.show', $training->id) }}" target="_blank"><i class="fas fa-external-link-alt me-2"></i> Presentasi Publik</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.trainings.destroy', $training->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelatihan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"><i class="fas fa-trash me-2"></i> Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr id="training-details-{{ $training->id }}" class="details-row" style="display:none;">
                        <td colspan="7">
                            <div class="p-3 rounded border bg-light">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <div class="card-container mb-3">
                                            <h6 class="mb-2">Informasi Pelatihan</h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="small text-muted">LPK / Penyelenggara</div>
                                                    <div class="fw-semibold">{{ $training->trainingCenter->institution_name ?? '-' }}</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="small text-muted">Kategori</div>
                                                    <div class="fw-semibold"><span class="badge bg-light text-dark border">{{ $training->category }}</span></div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Biaya</div>
                                                    <div class="fw-semibold">Rp {{ number_format($training->fee, 0, ',', '.') }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Durasi</div>
                                                    <div class="fw-semibold">{{ $training->duration }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Kuota Peserta</div>
                                                    <div class="fw-semibold">{{ $training->quota ?? 0 }} Orang</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Tanggal Mulai</div>
                                                    <div class="fw-semibold">{{ $training->start_date ? $training->start_date->format('d M Y') : '-' }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Instruktur</div>
                                                    <div class="fw-semibold">{{ $training->instructor }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Level</div>
                                                    <div class="fw-semibold">{{ $training->level }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Metode</div>
                                                    <div class="fw-semibold">{{ ucfirst($training->method) }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Status</div>
                                                    @if($training->is_active)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-container mb-3">
                                            <h6 class="mb-2">Deskripsi</h6>
                                            <div class="text-muted">{!! nl2br(e($training->description)) !!}</div>
                                        </div>
                                        <div class="card-container">
                                            <h6 class="mb-2">Silabus</h6>
                                            <div class="text-muted">{!! nl2br(e($training->syllabus)) !!}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card-container">
                                            <h6 class="mb-2">Statistik Pendaftar</h6>
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="stat-icon bg-purple-light me-2"><i class="fas fa-users"></i></div>
                                                <div>
                                                    <div class="fw-bold">{{ $training->enrollments->count() }}</div>
                                                    <small class="text-muted">Total Pendaftar</small>
                                                </div>
                                            </div>
                                            <div class="alert alert-info py-2 px-3 small mb-0">
                                                <i class="fas fa-info-circle me-1"></i>
                                                <strong>Sistem Rekomendasi:</strong>
                                                Pelatihan ini akan otomatis disarankan kepada kandidat yang memiliki skill yang cocok dengan <strong>Judul</strong>, <strong>Deskripsi</strong>, atau <strong>Kategori</strong> ({{ $training->category }}) pelatihan ini.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">Tidak ada data pelatihan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $trainings->links() }}
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.details-toggle').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            const row = document.getElementById('training-details-' + id);
            const table = this.closest('table');
            table.querySelectorAll('.details-row').forEach(function(r) {
                if (r !== row) r.style.display = 'none';
            });
            row.style.display = (row.style.display === 'none' || row.style.display === '') ? '' : 'none';
        });
    });
});
</script>
@endsection
