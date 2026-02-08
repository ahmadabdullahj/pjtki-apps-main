@extends('layouts.landing')

@section('title', 'Pelatihan Saya')

@section('content')
<div class="container py-5">

    <!-- HEADER -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold text-dark mb-1">🎓 Pusat Pelatihan</h2>
            <p class="text-secondary mb-0">
                Upgrade skill dan sertifikasi resmi untuk karier internasional Anda
            </p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <div class="dropdown">
                <button class="btn btn-primary-soft dropdown-toggle px-4 py-2 rounded-pill"
                    type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-2"></i>
                    {{ request('category') ? 'Kategori: ' . request('category') : 'Filter Kategori' }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
                    <li>
                        <a class="dropdown-item rounded-3 {{ !request('category') ? 'active' : '' }}"
                            href="{{ route('candidate.trainings') }}">
                            Semua Kategori
                        </a>
                    </li>
                    @foreach($categories as $category)
                    <li>
                        <a class="dropdown-item rounded-3 {{ request('category') == $category ? 'active' : '' }}"
                            href="{{ route('candidate.trainings', ['category' => $category]) }}">
                            {{ $category }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- MY TRAININGS -->
    @if($myTrainings->count() > 0)
    <div class="mb-5">
        <h4 class="fw-bold mb-4 border-start border-4 border-primary ps-3">
            Pelatihan Saya
        </h4>

        <div class="row g-4">
            @foreach($myTrainings as $enrollment)
            @if($enrollment->training)

            <div class="col-md-6 col-lg-4">
                <div class="card training-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">

                    <div class="position-relative">
                        @if($enrollment->training->image)
                        <img src="{{ asset('storage/' . $enrollment->training->image) }}"
                            class="card-img-top"
                            alt="{{ $enrollment->training->title }}"
                            style="height:180px;object-fit:cover;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                            style="height:180px;">
                            <i class="fas fa-chalkboard-teacher fa-3x text-muted opacity-25"></i>
                        </div>
                        @endif

                        <span class="badge bg-white text-dark shadow px-3 py-2 rounded-pill position-absolute top-0 end-0 m-3">
                            {{ $enrollment->training->category ?? 'Umum' }}
                        </span>
                    </div>

                    <div class="card-body p-4">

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

                        <span class="badge bg-{{ $statusClass }} px-3 py-2 rounded-pill mb-3 d-inline-block">
                            {{ $statusLabel }}
                        </span>

                        <h5 class="fw-bold mb-2">
                            {{ $enrollment->training->title }}
                        </h5>

                        <p class="text-muted small mb-3">
                            <i class="fas fa-building me-1"></i>
                            {{ $enrollment->training->trainingCenter->institution_name ?? 'Pusat Pelatihan' }}
                        </p>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Progress</span>
                                <span class="fw-bold">{{ $enrollment->current_progress }}%</span>
                            </div>

                            <div class="progress rounded-pill" style="height:8px;">
                                <div class="progress-bar"
                                    data-progress="{{ $enrollment->current_progress ?? 0 }}">
                                </div>
                            </div>

                        </div>

                        <div class="d-grid">
                            @if(!empty($enrollment->training->link))
                            <a href="{{ $enrollment->training->link }}"
                                target="_blank"
                                class="btn btn-primary rounded-pill fw-semibold">
                                Lanjutkan Belajar
                            </a>
                            @else
                            <button class="btn btn-secondary rounded-pill"
                                onclick="alert('Link pelatihan belum tersedia. Silakan hubungi admin.')">
                                Belum Ada Link
                            </button>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            @endif
            @endforeach
        </div>
    </div>
    @endif

    <!-- RECOMMENDED TRAININGS -->
    @if(isset($recommendedTrainings) && $recommendedTrainings->count() > 0)
    <div class="mb-5">
        <h4 class="fw-bold mb-4 border-start border-4 border-success ps-3">
            <i class="fas fa-star text-warning me-2"></i>Rekomendasi Untuk Anda
        </h4>

        <div class="row g-4">
            @foreach($recommendedTrainings as $training)
            <div class="col-md-6 col-lg-4">
                <div class="card training-card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="border: 2px solid #ffc107 !important;">
                    <div class="position-relative">
                        @if($training->image)
                        <img src="{{ asset('storage/' . $training->image) }}" class="card-img-top" alt="{{ $training->title }}" style="height:180px;object-fit:cover;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:180px;">
                            <i class="fas fa-chalkboard-teacher fa-3x text-muted opacity-25"></i>
                        </div>
                        @endif
                        <span class="badge bg-warning text-dark shadow px-3 py-2 rounded-pill position-absolute top-0 end-0 m-3">
                            Rekomendasi
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-2">{{ $training->title }}</h5>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-user-tie me-1"></i> {{ $training->instructor }}
                        </p>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-primary fw-bold">Rp {{ number_format($training->fee, 0, ',', '.') }}</span>
                            <span class="text-muted small"><i class="far fa-clock me-1"></i> {{ $training->duration }}</span>
                        </div>
                        <p class="text-muted small line-clamp-3">{{ Str::limit($training->description, 100) }}</p>
                    </div>

                    <div class="card-footer bg-white border-0 px-4 pb-4">
                        <div class="d-grid gap-2">
                            <form action="{{ route('candidate.trainings.buy', $training->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success rounded-pill fw-semibold w-100">
                                    <i class="fas fa-shopping-cart me-2"></i>Daftar Sekarang
                                </button>
                            </form>
                            <a href="{{ route('trainings.show', $training->id) }}" class="btn btn-outline-primary rounded-pill fw-semibold">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- AVAILABLE TRAININGS -->
    <div>
        <h4 class="fw-bold mb-4 border-start border-4 border-warning ps-3">
            Jelajahi Pelatihan
        </h4>

        <div class="row g-4">

            @forelse($trainings as $training)

            <div class="col-md-6 col-lg-4">
                <div class="card training-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">

                    <div class="position-relative">
                        @if($training->image)
                        <img src="{{ asset('storage/' . $training->image) }}"
                            class="card-img-top"
                            alt="{{ $training->title }}"
                            style="height:180px;object-fit:cover;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                            style="height:180px;">
                            <i class="fas fa-chalkboard-teacher fa-3x text-muted opacity-25"></i>
                        </div>
                        @endif

                        <span class="badge bg-white text-dark shadow px-3 py-2 rounded-pill position-absolute top-0 end-0 m-3">
                            {{ $training->category }}
                        </span>
                    </div>

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-2">{{ $training->title }}</h5>

                        <p class="text-muted small mb-3">
                            <i class="fas fa-user-tie me-1"></i>
                            {{ $training->instructor }}
                        </p>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-primary fw-bold">
                                Rp {{ number_format($training->fee, 0, ',', '.') }}
                            </span>
                            <span class="text-muted small">
                                <i class="far fa-clock me-1"></i>
                                {{ $training->duration }}
                            </span>
                        </div>

                        <p class="text-muted small line-clamp-3">
                            {{ Str::limit($training->description, 100) }}
                        </p>

                    </div>

                    <div class="card-footer bg-white border-0 px-4 pb-4">
                        <div class="d-grid gap-2">
                            <form action="{{ route('candidate.trainings.buy', $training->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary rounded-pill fw-semibold w-100">
                                    <i class="fas fa-shopping-cart me-2"></i>Daftar
                                </button>
                            </form>
                            <a href="{{ route('trainings.show', $training->id) }}"
                                class="btn btn-outline-primary rounded-pill fw-semibold">
                                Lihat Detail
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            @empty

            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted opacity-50 mb-3"></i>
                <h5 class="fw-bold text-muted">Belum ada pelatihan tersedia</h5>
                <p class="text-secondary">Silakan cek kembali nanti</p>
            </div>

            @endforelse

        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $trainings->links() }}
        </div>
    </div>

</div>

<!-- STYLE -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.progress-bar').forEach(bar => {
        const value = bar.dataset.progress || 0;
        bar.style.width = value + '%';
    });
});
</script>
<style>
    .training-card {
        transition: all .25s ease;
    }

    .training-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, .12) !important;
    }

    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .btn-primary-soft {
        background: rgba(13, 110, 253, .1);
        color: #0d6efd;
        border: none;
    }

    .btn-primary-soft:hover {
        background: #0d6efd;
        color: #fff;
    }

    .progress-bar {
        border-radius: 20px;
    }

    .badge {
        font-weight: 600;
    }

    .card-title {
        line-height: 1.4;
    }

    @media(max-width:768px) {
        .card-body {
            padding: 1.25rem !important;
        }
    }
    
</style>
@endsection