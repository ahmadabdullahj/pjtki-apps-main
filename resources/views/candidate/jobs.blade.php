@extends('layouts.landing')

@section('title', 'Lowongan Kerja')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold text-dark">Lowongan Kerja</h2>
            <p class="text-muted">Temukan peluang karir internasional terbaik untuk Anda</p>
        </div>
        <div class="col-md-6">
            <form action="{{ route('candidate.jobs') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Cari posisi atau negara..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    {{-- Recommendations Section --}}
    @if(isset($recommendedJobs) && $recommendedJobs->count() > 0)
    <div class="mb-5">
        <div class="d-flex align-items-center mb-3">
            <i class="fas fa-star text-warning fs-4 me-2"></i>
            <h4 class="fw-bold mb-0">Rekomendasi Untuk Anda</h4>
        </div>
        <div class="row g-4">
            @foreach($recommendedJobs as $job)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm border-top border-4 border-warning">
                        <div class="card-body">
                            <h6 class="fw-bold text-truncate">{{ $job->title }}</h6>
                            <p class="text-muted small mb-2">{{ $job->countryRef->name ?? 'Luar Negeri' }}</p>
                            <a href="{{ route('candidate.jobs.show', $job->id) }}" class="btn btn-sm btn-outline-warning w-100 stretched-link">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- All Jobs --}}
    <h5 class="fw-bold mb-3">Semua Lowongan</h5>
    <div class="row g-4">
        @if($jobs->count() > 0)
                @foreach($jobs as $job)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm hover-card">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="rounded-3 {{ $job->image ? 'overflow-hidden' : 'bg-primary bg-opacity-10 p-3 text-primary' }}" style="width: 60px; height: 60px;">
                                        @if($job->image)
                                            <img src="{{ asset('storage/' . $job->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $job->title }}">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100 w-100">
                                                <i class="fas fa-briefcase fa-2x"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <span class="badge bg-light text-dark border">{{ $job->contract_type }}</span>
                                </div>
                                <h5 class="card-title fw-bold mb-1">{{ $job->title }}</h5>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-map-marker-alt me-1 text-danger"></i> 
                                    {{ $job->countryRef->name ?? ($job->country ?? 'Luar Negeri') }}
                                </p>
                                
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-1 text-secondary small">
                                        <i class="fas fa-money-bill-wave me-2 w-20"></i> 
                                        <span>Rp {{ number_format($job->salary, 0, ',', '.') }} / bulan</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-1 text-secondary small">
                                        <i class="fas fa-building me-2 w-20"></i> 
                                        <span>{{ $job->company ?? 'Perusahaan Mitra' }}</span>
                                    </div>
                                    <div class="d-flex align-items-center text-secondary small">
                                        <i class="fas fa-clock me-2 w-20"></i> 
                                        <span>Tutup: {{ $job->deadline ? $job->deadline->format('d M Y') : '-' }}</span>
                                    </div>
                                </div>
                                
                                <p class="card-text text-muted small line-clamp-2 mb-4">
                                    {{ Str::limit($job->description, 100) }}
                                </p>
                            </div>
                            <div class="card-footer bg-white border-top-0 p-4 pt-0">
                                <a href="{{ route('candidate.jobs.show', $job->id) }}" class="btn btn-primary w-100 rounded-pill fw-bold">Lihat Detail & Lamar</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" alt="Empty" width="120" class="opacity-25 mb-4">
                    <h5 class="text-muted fw-bold">Belum ada lowongan tersedia</h5>
                    <p class="text-secondary">Silakan cek kembali nanti atau coba kata kunci lain.</p>
                </div>
            @endif
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $jobs->withQueryString()->links() }}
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
    .w-20 { width: 20px; }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
