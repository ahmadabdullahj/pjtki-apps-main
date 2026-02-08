@extends('layouts.landing')

@section('title', 'Beranda Mitra')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-center mb-4">Pilih Tipe Mitra Anda</h2>
    <p class="text-center text-muted mb-5">Daftarkan bisnis Anda dan terhubung dengan ekosistem PJTKI.</p>

    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-building text-primary fs-2"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Mitra Agensi</h6>
                    <p class="text-muted small mb-3">Daftarkan agensi Anda dan kelola proses kandidat.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('mitra.login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm rounded-pill px-3">Register</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-industry text-success fs-2"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Mitra Perusahaan</h6>
                    <p class="text-muted small mb-3">Daftarkan perusahaan Anda dan akses ringkasan kandidat.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('mitra.login') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-success btn-sm rounded-pill px-3">Register</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-school text-warning fs-2"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Mitra Pelatihan</h6>
                    <p class="text-muted small mb-3">Kelola program pelatihan dan peserta terdaftar.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('mitra.login') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-warning btn-sm rounded-pill px-3 text-white">Register</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-bullhorn text-danger fs-2"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Mitra Sales</h6>
                    <p class="text-muted small mb-3">Akses promosi, voucher, dan laporan performa.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('mitra.login') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-danger btn-sm rounded-pill px-3">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
