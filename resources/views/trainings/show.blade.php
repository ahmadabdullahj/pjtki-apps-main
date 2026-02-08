@extends('layouts.landing')

@section('title', $training->title)

@section('content')
<div class="bg-light py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('trainings.index') }}">Pelatihan</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $training->title }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4 p-lg-5">
                        <span class="badge bg-primary mb-3">{{ $training->category }}</span>
                        <h1 class="fw-bold mb-3">{{ $training->title }}</h1>
                        
                        <div class="d-flex flex-wrap gap-4 text-muted mb-4">
                            <div><i class="fas fa-building me-2"></i> {{ $training->trainingCenter->institution_name ?? '-' }}</div>
                            <div><i class="fas fa-map-marker-alt me-2"></i> {{ ucfirst($training->method) }}</div>
                            <div><i class="fas fa-clock me-2"></i> {{ $training->duration }}</div>
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">Deskripsi Pelatihan</h5>
                        <div class="mb-4 text-secondary">
                            {!! nl2br(e($training->description)) !!}
                        </div>

                        <h5 class="fw-bold mb-3">Apa yang akan dipelajari (Silabus)</h5>
                        <div class="p-4 bg-light rounded-3 mb-4">
                            {!! nl2br(e($training->syllabus)) !!}
                        </div>

                        <h5 class="fw-bold mb-3">Instruktur</h5>
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-secondary bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-chalkboard-teacher fa-2x text-secondary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $training->instructor }}</h6>
                                <small class="text-muted">Professional Instructor</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1;">
                    <div class="card-body p-4">
                        <h3 class="fw-bold text-success mb-1">Rp {{ number_format($training->fee, 0, ',', '.') }}</h3>
                        <p class="text-muted small mb-4">Biaya Investasi</p>

                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-calendar-check me-2 text-primary"></i> Mulai: <strong>{{ $training->start_date ? $training->start_date->format('d M Y') : 'Segera' }}</strong></li>
                            <li class="mb-2"><i class="fas fa-layer-group me-2 text-primary"></i> Level: <strong>{{ $training->level }}</strong></li>
                            <li class="mb-2"><i class="fas fa-certificate me-2 text-primary"></i> Sertifikat: <strong>Ya</strong></li>
                        </ul>

                        @auth
                            @if(Auth::user()->role == 'candidate')
                                @if($hasEnrolled)
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-1"></i> Anda sudah terdaftar.
                                    </div>
                                    <button class="btn btn-secondary w-100" disabled>Terdaftar</button>
                                @else
                                    <form action="{{ route('trainings.enroll', $training->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary w-100 btn-lg mb-2" onclick="return confirm('Apakah Anda yakin ingin mendaftar pelatihan ini?');">
                                            Daftar Sekarang
                                        </button>
                                    </form>
                                    <small class="text-muted d-block text-center">Kuota terbatas!</small>
                                @endif
                            @else
                                <div class="alert alert-info">
                                    Login sebagai <strong>Kandidat</strong> untuk mendaftar.
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-lg mb-2">Login untuk Daftar</a>
                            <small class="text-muted d-block text-center">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></small>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
