@extends('layouts.landing')
@php
    $user = Auth::user();
@endphp

@if(!$user)
    <div class="alert alert-danger">
        Session habis. Silakan login ulang.
    </div>
    @return
@endif

@section('title', 'Dashboard Mitra')

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    @if(!in_array(Auth::user()->role, ['admin', 'manager']) && !Auth::user()->referred_by)
    <div class="col-12 mb-3">
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center justify-content-between" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle fs-3 me-3 text-warning"></i>
                <div>
                    <h5 class="alert-heading fw-bold mb-1">Belum Memiliki Kode Referral?</h5>
                    <p class="mb-0 small">Segera klaim voucher dengan memasukkan kode referral untuk mendapatkan keuntungan lebih!</p>
                </div>
            </div>
            <button type="button" class="btn btn-warning fw-bold" data-bs-toggle="modal" data-bs-target="#claimVoucherModal">
                <i class="fas fa-ticket-alt me-2"></i> Klaim Voucher
            </button>
        </div>
    </div>
    @endif

    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden text-white" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
            <div class="card-body p-4 p-md-5 position-relative z-1">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
                        <p class="mb-0 text-light opacity-75">
                            @if(Auth::user()->role == 'agency_partner')
                                Mitra Agensi Resmi PJTKI
                            @elseif(Auth::user()->role == 'training_partner')
                                Mitra Lembaga Pelatihan Kerja
                            @elseif(Auth::user()->role == 'sales' || Auth::user()->role == 'sales_partner')
                                Mitra Sales & Marketing PJTKI
                            @elseif(Auth::user()->role == 'company_partner')
                                Mitra Perusahaan / Pemberi Kerja
                            @elseif(Auth::user()->role == 'candidate')
                                Kandidat Pekerja Migran Indonesia
                            @endif
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <span class="badge bg-light text-primary rounded-pill px-3 py-2 fw-bold fs-6">
                            <i class="fas fa-circle me-1 small text-success"></i> Status: Aktif
                        </span>
                    </div>
                </div>
                <i class="fas fa-chart-line position-absolute text-white opacity-10" style="font-size: 10rem; right: -2rem; bottom: -3rem;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Menu Grid -->
<h4 class="fw-bold mb-3 text-secondary">Menu Utama</h4>
<div class="row g-4 mb-5">
    @php
    $menus = [];

    if(Auth::user()->role == 'agency_partner') {
        $menus = [
            ['icon' => 'fas fa-id-card', 'color' => 'primary', 'label' => 'Peserta Masuk', 'route' => 'agency.candidates.index'],
            ['icon' => 'fas fa-plane', 'color' => 'success', 'label' => 'Peserta Terbang', 'route' => 'agency.candidates.flown'],
            ['icon' => 'fas fa-tasks', 'color' => 'info', 'label' => 'Peserta Proses', 'route' => 'agency.candidates.training'],
            ['icon' => 'fas fa-building-user', 'color' => 'warning', 'label' => 'Total Mitra bergabung', 'route' => 'agency.reports'],
            ['icon' => 'fas fa-building', 'color' => 'secondary', 'label' => 'Profil Agensi', 'route' => 'mitra.profile'],
            ['icon' => 'fas fa-wallet', 'color' => 'danger', 'label' => 'Keuangan', 'route' => 'agency.finance'],
        ];
    } elseif(Auth::user()->role == 'training_partner') {
        $menus = [
            ['icon' => 'fas fa-plus-square', 'color' => 'primary', 'label' => 'Tambah Pelatihan', 'route' => 'training.programs.create'],
            ['icon' => 'fas fa-book', 'color' => 'primary', 'label' => 'Kelola Program', 'route' => 'training.programs'],
            ['icon' => 'fas fa-users', 'color' => 'info', 'label' => 'Data Peserta', 'route' => 'training.candidates.index'],
            ['icon' => 'fas fa-user-check', 'color' => 'success', 'label' => 'Peserta Lolos', 'route' => 'training.candidates.flown'],
            ['icon' => 'fas fa-user-cog', 'color' => 'warning', 'label' => 'Peserta Proses', 'route' => 'training.candidates.training'],
            ['icon' => 'fas fa-user-clock', 'color' => 'secondary', 'label' => 'Peserta Pending', 'route' => 'training.reports'],
            ['icon' => 'fas fa-certificate', 'color' => 'warning', 'label' => 'Sertifikasi', 'route' => 'training.vouchers'],
            ['icon' => 'fas fa-school', 'color' => 'secondary', 'label' => 'Profil LPK', 'route' => 'mitra.profile'],
            ['icon' => 'fas fa-file-invoice-dollar', 'color' => 'danger', 'label' => 'Keuangan', 'route' => 'training.finance'],
        ];
    } elseif(Auth::user()->role == 'sales' || Auth::user()->role == 'sales_partner') {
        $menus = [
            ['icon' => 'fas fa-id-card', 'color' => 'primary', 'label' => 'Peserta Masuk', 'route' => 'sales.candidates.index'],
            ['icon' => 'fas fa-users', 'color' => 'info', 'label' => 'Peserta Berlatih', 'route' => 'sales.candidates.training'],
            ['icon' => 'fas fa-plane', 'color' => 'info', 'label' => 'Peserta Terbang', 'route' => 'sales.candidates.flown'],
            ['icon' => 'fas fa-ticket-alt', 'color' => 'success', 'label' => 'Kelola Voucher', 'route' => 'sales.vouchers'],
            ['icon' => 'fas fa-bullhorn', 'color' => 'warning', 'label' => 'Promosi', 'route' => 'sales.promotions'],
            ['icon' => 'fas fa-handshake', 'color' => 'primary', 'label' => 'Mitra Bergabung', 'route' => 'sales.partners.index'],
            ['icon' => 'fas fa-chart-pie', 'color' => 'secondary', 'label' => 'Laporan Sales', 'route' => 'sales.reports'],
            ['icon' => 'fas fa-wallet', 'color' => 'danger', 'label' => 'Keuangan', 'route' => 'sales.finance'],
        ];
    } elseif(Auth::user()->role == 'company_partner') {
        $menus = [
            ['icon' => 'fas fa-building', 'color' => 'primary', 'label' => 'Profil Perusahaan', 'route' => 'mitra.profile'],
            ['icon' => 'fas fa-file-alt', 'color' => 'info', 'label' => 'Dokumen Kerjasama', 'route' => 'mitra.documents'],
            ['icon' => 'fas fa-users', 'color' => 'success', 'label' => 'Ringkasan Kandidat', 'route' => '#'],
            ['icon' => 'fas fa-chart-line', 'color' => 'secondary', 'label' => 'Laporan Rekrutmen', 'route' => '#'],
        ];
    } elseif(Auth::user()->role == 'candidate') {
        $menus = [
            ['icon' => 'fas fa-briefcase', 'color' => 'primary', 'label' => 'Lowongan Kerja', 'route' => 'candidate.jobs'],
            ['icon' => 'fas fa-user-tie', 'color' => 'success', 'label' => 'Job Mandiri', 'route' => 'candidate.independent-jobs'],
            ['icon' => 'fas fa-graduation-cap', 'color' => 'warning', 'label' => 'Pelatihan Saya', 'route' => 'candidate.trainings'],
            ['icon' => 'fas fa-file-alt', 'color' => 'info', 'label' => 'Dokumen Saya', 'route' => 'candidate.documents'],
            ['icon' => 'fas fa-file-signature', 'color' => 'secondary', 'label' => 'Lamaran Saya', 'route' => 'candidate.applications'],
            ['icon' => 'fas fa-user-circle', 'color' => 'danger', 'label' => 'Profil Saya', 'route' => 'candidate.profile'],
        ];
    }
    @endphp

    @foreach($menus as $menu)
    <div class="col-6 col-md-4 col-lg-2">
        <a href="{{ $menu['route'] == '#' ? '#' : route($menu['route']) }}" class="card text-center text-decoration-none h-100 border-0 shadow-sm hover-shadow transition">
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
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Informasi Penting</h5>
            </div>
            <div class="card-body">
                @if(Auth::user()->role == 'candidate')
                <div class="alert alert-info border-0 d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle me-2 fs-4"></i>
                    <div>
                        <strong>Lengkapi Profil:</strong> Lengkapi data diri dan dokumen Anda untuk meningkatkan peluang diterima kerja.
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Lamaran Aktif
                        <span class="badge bg-primary rounded-pill">{{ isset($applications) ? $applications->where('status', 'applied')->count() : 0 }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Undangan Wawancara
                        <span class="badge bg-secondary rounded-pill">{{ isset($applications) ? $applications->where('status', 'interview')->count() : 0 }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Notifikasi Sistem
                        <span class="badge bg-danger rounded-pill">1</span>
                    </li>
                </ul>
                @elseif(Auth::user()->role == 'sales' || Auth::user()->role == 'sales_partner')
                
                @if(isset($referral_code))
                <div class="alert alert-primary border-0 mb-3" role="alert">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-share-alt me-2 fs-4"></i>
                        <h6 class="fw-bold mb-0">Kode Referral Anda</h6>
                    </div>
                    <div class="input-group">
                        <input type="text" class="form-control fw-bold text-center text-primary" value="{{ $referral_code }}" id="referralCode" readonly>
                        <button class="btn btn-primary" type="button" onclick="copyReferralCode()">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                    <small class="text-muted mt-1 d-block">Bagikan kode ini kepada kandidat atau mitra lain.</small>
                </div>
                <script>
                    function copyReferralCode() {
                        var copyText = document.getElementById("referralCode");
                        copyText.select();
                        copyText.setSelectionRange(0, 99999);
                        navigator.clipboard.writeText(copyText.value);
                        // Optional: Show a toast or small alert
                        // alert("Kode referral berhasil disalin: " + copyText.value);
                    }
                </script>
                @endif

                <div class="alert alert-success border-0 d-flex align-items-center" role="alert">
                    <i class="fas fa-bullhorn me-2 fs-4"></i>
                    <div>
                        <strong>Program Promo:</strong> Ajak lebih banyak kandidat dan dapatkan bonus komisi hingga 5% bulan ini!
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Peserta Baru (Minggu Ini)
                        <span class="badge bg-primary rounded-pill">0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Klaim Komisi
                        <span class="badge bg-warning rounded-pill">Proses</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Voucher Aktif
                        <span class="badge bg-success rounded-pill">5</span>
                    </li>
                </ul>
                @else
                <div class="alert alert-info border-0 d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle me-2 fs-4"></i>
                    <div>
                        <strong>Verifikasi Dokumen:</strong> Pastikan dokumen legalitas perusahaan Anda selalu up-to-date untuk menghindari pembekuan akun.
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Pesan Masuk
                        <span class="badge bg-primary rounded-pill">3</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Jadwal Meeting
                        <span class="badge bg-secondary rounded-pill">0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Notifikasi Sistem
                        <span class="badge bg-danger rounded-pill">1</span>
                    </li>
                </ul>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Statistik Ringkas</h5>
            </div>
            <div class="card-body">
                @if(Auth::user()->role == 'candidate')
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-primary mb-0">{{ isset($applications) ? $applications->count() : 0 }}</h4>
                            <small class="text-muted">Total Lamaran</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-success mb-0">{{ isset($applications) ? $applications->where('status', 'accepted')->count() : 0 }}</h4>
                            <small class="text-muted">Diterima</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-warning mb-0">{{ isset($applications) ? $applications->whereIn('status', ['applied', 'interview', 'pending'])->count() : 0 }}</h4>
                            <small class="text-muted">Proses</small>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-muted small mb-2">Kelengkapan Profil</p>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                @elseif(Auth::user()->role == 'training_partner')
                <div class="row g-3 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-primary mb-0">{{ $training_stats['total'] ?? 0 }}</h4>
                            <small class="text-muted">Total Peserta</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-warning mb-0">{{ $training_stats['active'] ?? 0 }}</h4>
                            <small class="text-muted">Sedang Pelatihan</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-success mb-0">{{ $training_stats['completed'] ?? 0 }}</h4>
                            <small class="text-muted">Lulus / Selesai</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-secondary mb-0">{{ $training_stats['pending'] ?? 0 }}</h4>
                            <small class="text-muted">Pending</small>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-muted small mb-2">Tingkat Kelulusan</p>
                    <div class="progress" style="height: 10px;">
                        @php
                            $total = ($training_stats['total'] ?? 0);
                            $passed = ($training_stats['passed'] ?? 0);
                            $percentage = $total > 0 ? ($passed / $total) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ isset($percentage) ? $percentage : 0 }}%" aria-valuenow="{{ isset($percentage) ? $percentage : 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                @elseif(Auth::user()->role == 'sales' || Auth::user()->role == 'sales_partner')
                <div class="row g-3 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-primary mb-0">{{ $sales_stats['participants'] ?? 0 }}</h4>
                            <small class="text-muted">Total Peserta</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-info mb-0">{{ $sales_stats['verifikasi'] ?? 0 }}</h4>
                            <small class="text-muted">Peserta Masuk</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-warning mb-0">{{ $sales_stats['training'] ?? 0 }}</h4>
                            <small class="text-muted">Peserta Training</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-success mb-0">{{ $sales_stats['flown'] ?? 0 }}</h4>
                            <small class="text-muted">Peserta Terbang</small>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="fw-bold text-primary mb-0">{{ $sales_stats['mitra_bergabung'] ?? 0 }}</h4>
                            <small class="text-muted">Total Mitra Bergabung</small>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="text-muted small mb-0">Total Komisi (Estimasi)</p>
                        <span class="fw-bold text-success">Rp {{ number_format($sales_stats['commission'] ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($sales_stats['participants'] ?? 0) > 0 ? 100 : 0 }}%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                @else
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-primary mb-0">0</h4>
                            <small class="text-muted">Total Transaksi</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-success mb-0">0</h4>
                            <small class="text-muted">Sukses</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <h4 class="fw-bold text-warning mb-0">0</h4>
                            <small class="text-muted">Pending</small>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-muted small mb-2">Progress Target Bulanan</p>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                @endif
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
@endsection

<!-- Claim Voucher Modal -->
<div class="modal fade" id="claimVoucherModal" tabindex="-1" aria-labelledby="claimVoucherModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="claimVoucherModalLabel">Klaim Voucher Referral</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('mitra.claim-referral') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="referral_code" class="form-label fw-bold">Masukkan Kode Referral</label>
                        <input type="text" class="form-control form-control-lg text-center font-monospace text-uppercase" id="referral_code" name="referral_code" placeholder="CONTOH: SP-123456" required>
                        <div class="form-text text-center">Pastikan kode referral valid untuk mendapatkan bonus.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Klaim Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
