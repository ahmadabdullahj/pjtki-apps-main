@extends('layouts.landing')

@section('title', 'Pelatihan Saya')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold text-dark">Pusat Pelatihan</h2>
            <p class="text-muted">Tingkatkan kompetensi Anda melalui program pelatihan bersertifikat.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-outline-primary"><i class="fas fa-filter me-2"></i> Filter Kategori</button>
        </div>
    </div>

    <!-- My Enrolled Trainings -->
    @if($myTrainings->count() > 0)
    <div class="mb-5">
        <h4 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Pelatihan Saya</h4>
        <div class="row g-4">
            @foreach($myTrainings as $enrollment)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $enrollment->training->category ?? 'Umum' }}</span>
                            @php
                                $statusClass = match($enrollment->status) {
                                    'active' => 'success',
                                    'completed' => 'primary',
                                    'dropped' => 'danger',
                                    default => 'secondary'
                                };
                                $statusLabel = match($enrollment->status) {
                                    'active' => 'Sedang Berjalan',
                                    'completed' => 'Selesai',
                                    'dropped' => 'Dibatalkan',
                                    default => ucfirst($enrollment->status)
                                };
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>
                        <h5 class="card-title fw-bold mb-2">{{ $enrollment->training->title }}</h5>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-building me-1"></i> {{ $enrollment->training->trainingCenter->institution_name ?? 'Pusat Pelatihan' }}
                        </p>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Progres</span>
                                <span class="fw-bold">{{ $enrollment->current_progress }}%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $enrollment->current_progress }}%" aria-valuenow="{{ $enrollment->current_progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <a href="#" class="btn btn-primary btn-sm">Lanjutkan Belajar</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Available Trainings -->
    <div class="mb-4">
        <h4 class="fw-bold mb-3 border-start border-4 border-warning ps-3">Jelajahi Pelatihan</h4>
        
        <div class="row g-4">
            @forelse($trainings as $training)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="position-relative">
                            <!-- Placeholder image -->
                            <div class="bg-light w-100 d-flex align-items-center justify-content-center text-secondary" style="height: 160px;">
                                <i class="fas fa-chalkboard-teacher fa-3x opacity-25"></i>
                            </div>
                            <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm">{{ $training->category }}</span>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">{{ $training->title }}</h5>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-user-tie me-1"></i> {{ $training->instructor }}
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-primary fw-bold">Rp {{ number_format($training->fee, 0, ',', '.') }}</span>
                                <span class="text-muted small"><i class="far fa-clock me-1"></i> {{ $training->duration }}</span>
                            </div>
                            
                            <p class="card-text text-muted small line-clamp-3 mb-0">
                                {{ Str::limit($training->description, 100) }}
                            </p>
                        </div>
                        <div class="card-footer bg-white border-top-0 p-4 pt-0">
                            <div class="d-grid">
                                <a href="#" class="btn btn-outline-primary fw-bold">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-box-open fa-3x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted fw-bold">Belum ada pelatihan tersedia</h5>
                    <p class="text-secondary">Silakan cek kembali nanti.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $trainings->links() }}
        </div>
    </div>
</div>

<style>
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
</style>
@endsection
