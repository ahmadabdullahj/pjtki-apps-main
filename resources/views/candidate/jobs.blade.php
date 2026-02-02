@extends('layouts.landing')

@section('title', 'Lowongan Kerja')

@section('content')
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

<div class="row g-4">
    @if($jobs->count() > 0)
            @foreach($jobs as $job)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="rounded-3 bg-primary bg-opacity-10 p-3 text-primary">
                                    <i class="fas fa-briefcase fa-2x"></i>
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
                            <a href="#" class="btn btn-primary w-100 rounded-pill fw-bold">Lihat Detail & Lamar</a>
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