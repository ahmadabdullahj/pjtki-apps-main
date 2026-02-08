@extends('layouts.landing')

@section('title', 'Pelatihan - Level ' . $enrollment->training->level)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-primary text-white p-4">
                    <h4 class="fw-bold mb-0">Program Pelatihan: {{ $enrollment->training->title }}</h4>
                    <p class="mb-0 opacity-75">Level {{ $enrollment->training->level }} &bull; {{ $enrollment->training->category }}</p>
                </div>
                <div class="card-body p-4">
                    
                    {{-- Status Indicator --}}
                    <div class="text-center mb-5">
                        <div class="d-inline-block rounded-pill px-4 py-2 fw-bold text-uppercase mb-3
                            @if($enrollment->status == 'lolos') bg-success bg-opacity-10 text-success
                            @elseif($enrollment->status == 'gagal') bg-danger bg-opacity-10 text-danger
                            @elseif($enrollment->status == 'training') bg-primary bg-opacity-10 text-primary
                            @else bg-warning bg-opacity-10 text-warning @endif">
                            Status: {{ ucfirst($enrollment->status) }}
                        </div>
                        
                        @if($enrollment->status == 'pending')
                            <p class="text-muted">Menunggu verifikasi admin/instruktur untuk memulai pelatihan.</p>
                        @elseif($enrollment->status == 'training')
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 60%"></div>
                            </div>
                            <p class="text-muted mt-2">Sedang dalam masa pelatihan. Ikuti instruksi instruktur.</p>
                        @elseif($enrollment->status == 'lolos')
                            <h3 class="fw-bold text-success mb-2">Selamat! Anda Lulus Level Ini</h3>
                            <p class="text-muted">Silakan lanjutkan ke tahap berikutnya.</p>
                        @elseif($enrollment->status == 'gagal')
                            <h3 class="fw-bold text-danger mb-2">Maaf, Anda Belum Lulus</h3>
                            <p class="text-muted">Silakan coba lagi atau hubungi instruktur.</p>
                        @endif
                    </div>

                    {{-- Action Area --}}
                    <div class="bg-light rounded-3 p-4">
                        @if($enrollment->status == 'lolos')
                            <h5 class="fw-bold mb-3">Langkah Selanjutnya</h5>
                            
                            {{-- Check if next level exists --}}
                            @php
                                $nextLevel = \App\Models\Training::where('category', $enrollment->training->category)
                                            ->where('level', $enrollment->training->level + 1)
                                            ->first();
                            @endphp

                            @if($nextLevel)
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $nextLevel->title }} (Level {{ $nextLevel->level }})</h6>
                                        <p class="text-muted small mb-0">Biaya Pelatihan: Rp {{ number_format($nextLevel->fee, 0, ',', '.') }}</p>
                                    </div>
                                    <form action="{{ route('candidate.training.pay', $enrollment->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary fw-bold">
                                            Bayar & Lanjut <i class="fas fa-arrow-right ms-2"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="alert alert-success border-0 d-flex align-items-center">
                                    <i class="fas fa-trophy fs-3 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Semua Level Selesai!</h6>
                                        <p class="mb-0">Anda siap untuk tahap Interview User.</p>
                                    </div>
                                </div>
                                <a href="{{ route('candidate.interview.start', $enrollment->id) }}" class="btn btn-success w-100 fw-bold py-3">
                                    Mulai Proses Interview <i class="fas fa-briefcase ms-2"></i>
                                </a>
                            @endif

                        @elseif($enrollment->status == 'gagal')
                            <button class="btn btn-outline-danger w-100">Ulangi Level Ini</button>
                        @else
                            <div class="d-flex align-items-center text-muted">
                                <i class="fas fa-info-circle me-2"></i>
                                <span>Ikuti jadwal pelatihan yang telah ditentukan.</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-4 text-center">
                        <a href="{{ route('candidate.dashboard') }}" class="text-decoration-none text-muted small">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
