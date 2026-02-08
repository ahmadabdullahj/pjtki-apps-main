@extends('layouts.landing')

@section('title', 'Dashboard Kandidat')

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden text-white" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
            <div class="card-body p-4 p-md-5 position-relative z-1">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-2">Selamat Datang, {{ $user->name }}!</h2>
                        <p class="mb-0 text-light opacity-75">Kandidat Pekerja Migran Indonesia</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <span class="badge bg-light text-primary rounded-pill px-3 py-2 fw-bold fs-6">
                            <i class="fas fa-check-circle me-1 small text-success"></i> Status: {{ ucfirst($user->status ?? 'Aktif') }}
                        </span>
                    </div>
                </div>
                <i class="fas fa-user-tie position-absolute text-white opacity-10" style="font-size: 10rem; right: -2rem; bottom: -3rem;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Timeline Progress Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-tasks me-2 text-primary"></i>Status Perjalanan Karir</h5>
                <span class="badge bg-light text-dark">{{ count(array_filter($timeline, fn($s) => $s['status'] == 'completed')) }} / {{ count($timeline) }} Selesai</span>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($timeline as $key => $step)
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-start p-3 rounded-3 border {{ $step['status'] == 'current' ? 'border-primary bg-light' : ($step['status'] == 'completed' ? 'border-success bg-white' : ($step['status'] == 'failed' ? 'border-danger bg-light' : 'border-light bg-white')) }}">
                                <div class="flex-shrink-0 me-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center
                                        {{ $step['status'] == 'completed' ? 'bg-success text-white' : ($step['status'] == 'current' || $step['status'] == 'process' ? 'bg-primary text-white' : ($step['status'] == 'failed' ? 'bg-danger text-white' : 'bg-secondary text-white opacity-50')) }}"
                                        style="width: 40px; height: 40px;">
                                        @if($step['status'] == 'completed') <i class="fas fa-check"></i>
                                        @elseif($step['status'] == 'failed') <i class="fas fa-times"></i>
                                        @else <i class="{{ $step['icon'] }}"></i>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1 {{ $step['status'] == 'pending' ? 'text-muted' : '' }}">{{ $step['label'] }}</h6>
                                    
                                    <div class="mt-2">
                                        @if(isset($step['action']))
                                            <a href="{{ $step['action'] }}" class="btn btn-sm btn-{{ $step['status'] == 'failed' ? 'danger' : 'primary' }} rounded-pill px-3">
                                                {{ $step['action_text'] }} <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        @elseif($step['status'] == 'current')
                                            <span class="badge bg-warning text-dark">Sedang Berjalan</span>
                                        @elseif($step['status'] == 'process')
                                            <span class="badge bg-info text-dark">Menunggu Proses</span>
                                        @elseif($step['status'] == 'completed')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-light text-muted border">Menunggu</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Referral Code Section -->
@if(!$user->referred_by)
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h5 class="fw-bold text-primary mb-1"><i class="fas fa-ticket-alt me-2"></i>Punya Kode Referral?</h5>
                    <p class="mb-0 text-muted">Klaim kode referral untuk mendapatkan Voucher Potongan Biaya Pelatihan!</p>
                </div>
                <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#referralModal">
                    Klaim Voucher <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Referral Modal -->
<div class="modal fade" id="referralModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Klaim Kode Referral</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('candidate.claim.referral') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase fw-bold">Masukkan Kode</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-hashtag text-muted"></i></span>
                            <input type="text" name="referral_code" class="form-control border-start-0 bg-light" placeholder="Contoh: AG-12345" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Verifikasi & Klaim Voucher</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recommended Trainings -->
@if(isset($recommendedTrainings) && $recommendedTrainings->count() > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-star me-2"></i>Rekomendasi Pelatihan</h5>
                <a href="{{ route('candidate.trainings') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($recommendedTrainings as $training)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                                <img src="{{ $training->thumbnail ? asset('storage/'.$training->thumbnail) : 'https://via.placeholder.com/300x200?text=Pelatihan' }}" class="card-img-top" alt="{{ $training->title }}" style="height: 180px; object-fit: cover;">
                                <div class="card-body">
                                    <div class="mb-2">
                                        <span class="badge bg-warning text-dark"><i class="fas fa-star me-1"></i>Rekomendasi</span>
                                        <span class="badge bg-info text-dark">{{ $training->category }}</span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-2">{{ $training->title }}</h6>
                                    <p class="text-muted small mb-3">{{ Str::limit($training->description, 80) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-primary fw-bold">Rp {{ number_format($training->fee, 0, ',', '.') }}</span>
                                        <form action="{{ route('candidate.trainings.buy', $training->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Daftar</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Menu Grid -->
@if(!$user->phone || !$user->phone_verified_at)
<div class="alert alert-warning border-0 shadow-sm mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="fas fa-exclamation-triangle fs-2 text-warning"></i>
        </div>
        <div class="flex-grow-1">
            <h5 class="alert-heading fw-bold mb-1">Verifikasi Nomor HP Diperlukan</h5>
            <p class="mb-0">Untuk keamanan dan notifikasi, mohon lengkapi dan verifikasi nomor HP Anda.</p>
        </div>
        <div class="ms-3">
            <a href="{{ route('candidate.profile') }}" class="btn btn-warning fw-bold text-dark">
                <i class="fas fa-mobile-alt me-2"></i>Verifikasi Sekarang
            </a>
        </div>
    </div>
</div>
@endif

<h4 class="fw-bold mb-3 text-secondary">Menu Utama</h4>
<div class="row g-4 mb-5">
    @php
    $menus = [
        ['icon' => 'fas fa-briefcase', 'color' => 'primary', 'label' => 'Lowongan Kerja', 'route' => 'candidate.jobs'],
        ['icon' => 'fas fa-user-tie', 'color' => 'success', 'label' => 'Job Mandiri', 'route' => 'jobs.independent.index'],
        ['icon' => 'fas fa-graduation-cap', 'color' => 'warning', 'label' => 'Pelatihan Saya', 'route' => 'candidate.trainings'],
        ['icon' => 'fas fa-file-alt', 'color' => 'info', 'label' => 'Dokumen Saya', 'route' => 'candidate.documents'],
        ['icon' => 'fas fa-file-signature', 'color' => 'secondary', 'label' => 'Lamaran Saya', 'route' => 'candidate.applications'],
        ['icon' => 'fas fa-user-circle', 'color' => 'danger', 'label' => 'Profil Saya', 'route' => 'candidate.profile'],
    ];
    @endphp

    @foreach($menus as $menu)
    <div class="col-6 col-md-4 col-lg-2">
        <a href="{{ route($menu['route']) }}" class="card text-center text-decoration-none h-100 border-0 shadow-sm hover-shadow transition">
            <div class="card-body">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="{{ $menu['icon'] }} text-{{ $menu['color'] }} fs-3"></i>
                </div>
                <h6 class="card-title text-dark mb-0 small">{{ $menu['label'] }}</h6>
            </div>
        </a>
    </div>
    @endforeach
</div>

<!-- Quick Stats / Info -->
<div class="row g-4 mb-5">
    <!-- Informasi Penting -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Informasi Penting</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0 d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle me-2 fs-4"></i>
                    <div>
                        <strong>Lengkapi Profil:</strong> Lengkapi data diri dan dokumen Anda untuk meningkatkan peluang diterima kerja.
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Lamaran Aktif
                        <span class="badge bg-primary rounded-pill">{{ $activeApplications }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Undangan Wawancara
                        <span class="badge bg-secondary rounded-pill">{{ $interviewApplications }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Notifikasi Sistem
                        <span class="badge bg-danger rounded-pill">1</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Statistik Ringkas -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Statistik Ringkas</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-primary mb-0">{{ $totalApplications }}</h4>
                            <small class="text-muted">Total Lamaran</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-success mb-0">{{ $acceptedApplications }}</h4>
                            <small class="text-muted">Diterima</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-warning mb-0">{{ $processApplications }}</h4>
                            <small class="text-muted">Proses</small>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-muted small mb-2">Kelengkapan Profil</p>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="mt-2 text-end">
                        <small class="text-muted">75% Lengkap</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }

    .transition {
        transition: all .3s ease;
    }
</style>

@if(isset($isVerified) && !$isVerified)
<!-- Verification Modal -->
<div class="modal fade" id="verificationModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold text-warning-emphasis"><i class="fas fa-exclamation-triangle me-2"></i>Lengkapi Profil Anda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted mb-4">Halo <strong>{{ $user->name }}</strong>! Akun Anda saat ini berstatus <strong>Pending</strong>. Mohon lengkapi data berikut untuk mengaktifkan akun dan mulai melamar pekerjaan.</p>
                
                <div class="list-group mb-4">
                    <a href="{{ route('candidate.profile') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                        <div>
                            <i class="fas fa-user me-2 text-primary"></i> Data Diri (Bio, Telepon, Alamat)
                        </div>
                        @if($user->profile && $user->profile->phone && $user->profile->address)
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        @else
                            <i class="fas fa-times-circle text-danger fs-5"></i>
                        @endif
                    </a>
                    <a href="{{ route('candidate.documents') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                        <div>
                            <i class="fas fa-file-upload me-2 text-info"></i> Upload CV & Dokumen
                        </div>
                        @if(\App\Models\CandidateDetail::where('user_id', $user->id)->whereNotNull('resume_file')->exists())
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        @else
                            <i class="fas fa-times-circle text-danger fs-5"></i>
                        @endif
                    </a>
                    <a href="{{ route('candidate.profile') }}#skills" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                        <div>
                            <i class="fas fa-tools me-2 text-secondary"></i> Keahlian (Skills)
                        </div>
                        @if(\App\Models\CandidateDetail::where('user_id', $user->id)->whereNotNull('skills')->exists())
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        @else
                            <i class="fas fa-times-circle text-danger fs-5"></i>
                        @endif
                    </a>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('candidate.profile') }}" class="btn btn-primary fw-bold py-2">Lengkapi Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var myModal = new bootstrap.Modal(document.getElementById('verificationModal'));
        myModal.show();
    });
</script>
@endif

@endsection
