@extends('layouts.app')

@section('title', 'Detail Pelatihan')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Detail Pelatihan: {{ $training->title }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.trainings.index') }}">Trainings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-container mb-4">
            <h5 class="mb-3">Informasi Pelatihan</h5>
            <table class="table table-borderless">
                <tr>
                    <th width="30%">Judul</th>
                    <td>{{ $training->title }}</td>
                </tr>
                <tr>
                    <th>LPK / Penyelenggara</th>
                    <td>{{ $training->trainingCenter->institution_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td><span class="badge bg-light text-dark border">{{ $training->category }}</span></td>
                </tr>
                <tr>
                    <th>Biaya</th>
                    <td>Rp {{ number_format($training->fee, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Durasi</th>
                    <td>{{ $training->duration }}</td>
                </tr>
                <tr>
                    <th>Kuota Peserta</th>
                    <td>{{ $training->quota ?? 0 }} Orang</td>
                </tr>
                <tr>
                    <th>Tanggal Mulai</th>
                    <td>{{ $training->start_date ? $training->start_date->format('d M Y') : '-' }}</td>
                </tr>
                <tr>
                    <th>Instruktur</th>
                    <td>{{ $training->instructor }}</td>
                </tr>
                <tr>
                    <th>Level</th>
                    <td>{{ $training->level }}</td>
                </tr>
                <tr>
                    <th>Metode</th>
                    <td>{{ ucfirst($training->method) }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($training->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
            </table>

            <h5 class="mb-3 mt-4">Deskripsi</h5>
            <p>{!! nl2br(e($training->description)) !!}</p>

            <h5 class="mb-3 mt-4">Silabus</h5>
            <p>{!! nl2br(e($training->syllabus)) !!}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-container mb-4">
            <h5 class="mb-3">Statistik Pendaftar</h5>
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon bg-purple-light me-3"><i class="fas fa-users"></i></div>
                <div>
                    <h5 class="mb-0">{{ $training->enrollments->count() }}</h5>
                    <small class="text-muted">Total Pendaftar</small>
                </div>
            </div>
            
            <a href="{{ $training->link ?? '#' }}" target="_blank" class="btn btn-primary w-100 mb-2 {{ empty($training->link) ? 'disabled' : '' }}">
                <i class="fas fa-link me-2"></i> Lanjutkan Belajar
            </a>

            <a href="{{ route('admin.trainings.edit', $training->id) }}" class="btn btn-warning w-100 mb-2"><i class="fas fa-edit me-2"></i> Edit Pelatihan</a>
            
            <form action="{{ route('admin.trainings.destroy', $training->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelatihan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger w-100"><i class="fas fa-trash me-2"></i> Hapus Pelatihan</button>
            </form>
        </div>

        <div class="card-container">
            <h5 class="mb-3">Peserta Terbaru</h5>
            <ul class="list-group list-group-flush">
                @forelse($training->enrollments->take(5) as $enrollment)
                    @php
                        $statusClass = match($enrollment->status) {
                            'daftar_pelatihan' => 'bg-secondary',
                            'proses' => 'bg-info text-dark',
                            'training' => 'bg-primary',
                            'lolos' => 'bg-success',
                            'tidak_lolos' => 'bg-danger',
                            'pending' => 'bg-warning text-dark',
                            'active' => 'bg-primary',
                            'completed' => 'bg-success',
                            'dropped' => 'bg-danger',
                            default => 'bg-light text-dark border'
                        };
                        $statusLabel = match($enrollment->status) {
                            'daftar_pelatihan' => 'Daftar',
                            'proses' => 'Proses',
                            'training' => 'Training',
                            'lolos' => 'Lolos',
                            'tidak_lolos' => 'Gagal',
                            'pending' => 'Pending',
                            'active' => 'Aktif',
                            'completed' => 'Selesai',
                            'dropped' => 'Gugur',
                            default => ucfirst($enrollment->status ?? '-')
                        };
                    @endphp
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">{{ $enrollment->candidate->name ?? 'User Deleted' }}</div>
                            <small class="text-muted">{{ $enrollment->created_at->format('d M Y') }}</small>
                        </div>
                        <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-center text-muted">Belum ada peserta.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
