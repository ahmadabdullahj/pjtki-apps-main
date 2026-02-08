@extends('layouts.landing')

@section('title', 'Rekomendasi Upskill')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-primary bg-opacity-10 p-4 rounded-3 border border-primary">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold text-primary mb-2">
                            <i class="fas fa-rocket me-2"></i>Rekomendasi Upskill
                        </h2>
                        @if($job)
                            <p class="lead mb-0">
                                Tingkatkan skill Anda untuk meningkatkan peluang diterima di posisi 
                                <span class="fw-bold text-dark">{{ $job->title }}</span> 
                                di <span class="fw-bold text-dark">{{ $job->company }}</span>.
                            </p>
                        @else
                            <p class="lead mb-0">
                                Temukan pelatihan yang tepat untuk meningkatkan karir Anda.
                            </p>
                        @endif
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="{{ route('candidate.applications') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Lamaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Filter -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Filter Metode</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('candidate.upskill.search', ['job_id' => $job ? $job->id : null, 'level' => request('level')]) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ !$type ? 'active' : '' }}">
                            Semua Metode
                            @if(!$type) <i class="fas fa-check"></i> @endif
                        </a>
                        <a href="{{ route('candidate.upskill.search', ['job_id' => $job ? $job->id : null, 'type' => 'online', 'level' => request('level')]) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $type == 'online' ? 'active' : '' }}">
                            Online
                            @if($type == 'online') <i class="fas fa-check"></i> @endif
                        </a>
                        <a href="{{ route('candidate.upskill.search', ['job_id' => $job ? $job->id : null, 'type' => 'offline', 'level' => request('level')]) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $type == 'offline' ? 'active' : '' }}">
                            Offline (Tatap Muka)
                            @if($type == 'offline') <i class="fas fa-check"></i> @endif
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="card border-0 shadow-sm mt-4 bg-light">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="fas fa-info-circle text-info me-2"></i>Mengapa Upskill?</h6>
                    <p class="small text-muted mb-0">
                        Kandidat dengan sertifikat pelatihan yang relevan memiliki peluang <strong>3x lebih besar</strong> untuk diterima bekerja.
                    </p>
                </div>
            </div>
        </div>

        <!-- Training List -->
        <div class="col-lg-9">
            @if(request('level'))
                <div class="alert alert-warning border-0 shadow-sm mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-layer-group fs-4 me-3 text-warning"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Rekomendasi Upskill Level {{ request('level') }}</h5>
                            <p class="mb-0 small">Menampilkan program pelatihan khusus untuk tingkat keahlian Level {{ request('level') }}.</p>
                        </div>
                        <a href="{{ route('candidate.upskill.search', ['job_id' => $job ? $job->id : null, 'type' => $type]) }}" class="btn btn-sm btn-outline-dark ms-auto">
                            <i class="fas fa-times me-1"></i> Reset Level
                        </a>
                    </div>
                </div>
            @endif

            @if($upskillTrainings->count() > 0)
                <div class="row g-4">
                    @foreach($upskillTrainings as $training)
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $training->category }}</span>
                                        <span class="badge {{ $training->method == 'online' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ ucfirst($training->method) }}
                                        </span>
                                    </div>
                                    
                                    <h5 class="card-title fw-bold mb-2">
                                        <a href="{{ route('trainings.show', $training->id) }}" class="text-decoration-none text-dark stretched-link">
                                            {{ $training->title }}
                                        </a>
                                    </h5>
                                    
                                    <p class="text-muted small mb-3">
                                        <i class="fas fa-building me-1"></i> {{ $training->trainingCenter->institution_name ?? 'Lembaga Pelatihan' }}
                                    </p>
                                    
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="me-3">
                                            <i class="far fa-clock text-muted me-1"></i> {{ $training->duration }}
                                        </div>
                                        <div>
                                            <i class="fas fa-tag text-muted me-1"></i> Rp {{ number_format($training->fee, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    
                                    <p class="card-text text-muted small line-clamp-2">
                                        {{ Str::limit($training->description, 100) }}
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                                    <div class="d-grid">
                                        <a href="{{ route('trainings.show', $training->id) }}" class="btn btn-outline-primary btn-sm">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-4">
                    {{ $upskillTrainings->appends(['job_id' => $job ? $job->id : null, 'type' => $type])->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486831.png" alt="Not Found" width="80" class="opacity-50 mb-3">
                    <h5 class="text-muted">Tidak ada rekomendasi pelatihan ditemukan.</h5>
                    <p class="text-muted small">Coba ubah filter atau cari lowongan lain.</p>
                    <a href="{{ route('candidate.trainings') }}" class="btn btn-primary btn-sm mt-2">Lihat Semua Pelatihan</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
