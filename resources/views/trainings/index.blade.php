@extends('layouts.app')

@section('title', 'Daftar Pelatihan')

@section('content')
<div class="bg-primary py-5 mb-5 text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-5 fw-bold">Tingkatkan Keahlianmu</h1>
                <p class="lead">Ikuti pelatihan bersertifikat untuk meningkatkan peluang kerja di luar negeri.</p>
            </div>
            <div class="col-md-6">
                <form action="{{ route('trainings.index') }}" method="GET" class="card card-body text-dark border-0 shadow-sm">
                    <div class="input-group input-group-lg">
                        <input type="text" name="search" class="form-control" placeholder="Cari pelatihan..." value="{{ request('search') }}">
                        <button class="btn btn-warning" type="submit"><i class="fas fa-search"></i> Cari</button>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted fw-bold text-uppercase">Kategori Populer:</small>
                        <a href="{{ route('trainings.index', ['category' => 'Bahasa']) }}" class="badge bg-light text-dark border text-decoration-none ms-1">Bahasa</a>
                        <a href="{{ route('trainings.index', ['category' => 'Teknik']) }}" class="badge bg-light text-dark border text-decoration-none ms-1">Teknik</a>
                        <a href="{{ route('trainings.index', ['category' => 'Kesehatan']) }}" class="badge bg-light text-dark border text-decoration-none ms-1">Kesehatan</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        @forelse($trainings as $training)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm hover-shadow transition-all border-0">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $training->category }}</span>
                        <span class="text-muted small"><i class="fas fa-video me-1"></i> {{ ucfirst($training->method) }}</span>
                    </div>
                </div>
                <div class="card-body px-4">
                    <h5 class="card-title fw-bold mb-3">
                        <a href="{{ route('trainings.show', $training->id) }}" class="text-dark text-decoration-none stretched-link">{{ $training->title }}</a>
                    </h5>
                    <p class="card-text text-muted small mb-4">{{ Str::limit($training->description, 100) }}</p>
                    
                    <div class="d-flex align-items-center mb-2">
                        <div class="me-3 text-muted small">
                            <i class="fas fa-calendar-alt me-1 text-warning"></i> {{ $training->start_date ? $training->start_date->format('d M Y') : 'Segera' }}
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-clock me-1 text-info"></i> {{ $training->duration }}
                        </div>
                    </div>
                    <div class="text-muted small mb-3">
                        <i class="fas fa-building me-1"></i> {{ $training->trainingCenter->institution_name ?? 'Penyelenggara' }}
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 px-4 pb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fw-bold text-success fs-5">
                            Rp {{ number_format($training->fee, 0, ',', '.') }}
                        </div>
                        <a href="{{ route('trainings.show', $training->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Detail</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/gray/question-mark.svg" alt="Empty" width="150" class="mb-3 opacity-50">
            <h4>Belum ada pelatihan tersedia</h4>
            <p class="text-muted">Coba ubah kata kunci pencarian atau kembali lagi nanti.</p>
            <a href="{{ route('trainings.index') }}" class="btn btn-primary mt-2">Reset Pencarian</a>
        </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $trainings->links() }}
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>
@endsection
