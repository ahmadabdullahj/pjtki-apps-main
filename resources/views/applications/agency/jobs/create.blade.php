@extends('layouts.landing')

@section('title', 'Buat Lowongan Kerja')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu Agency
                    </div>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('agency.candidates.index') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-users me-2"></i> Data Kandidat</span>
                            <span class="badge bg-primary rounded-pill">{{ $stats['process'] ?? 0 }}</span>
                        </span>
                    </a>
                    <a href="{{ route('agency.candidates.training') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-graduation-cap me-2"></i> Proses Pelatihan</span>
                            <span class="badge bg-info rounded-pill">{{ $stats['training'] ?? 0 }}</span>
                        </span>
                    </a>
                    <a href="{{ route('agency.candidates.flown') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-plane me-2"></i> Sudah Terbang</span>
                            <span class="badge bg-success rounded-pill">{{ $stats['flown'] ?? 0 }}</span>
                        </span>
                    </a>
                    
                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Manajemen
                    </div>
                    <a href="{{ route('agency.jobs.index') }}" class="list-group-item list-group-item-action py-3 active">
                        <i class="fas fa-briefcase me-2"></i> Lowongan Kerja
                    </a>
                    <a href="{{ route('agency.fees.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-tags me-2"></i> Fee Negara
                    </a>
                    <a href="{{ route('agency.countries.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-globe-asia me-2"></i> Negara Tujuan
                    </a>

                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Keuangan & Laporan
                    </div>
                    <a href="{{ route('agency.finance') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('agency.reports') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-plus-circle me-2"></i> Buat Lowongan Baru</h5>
                <a href="{{ route('agency.jobs.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('agency.jobs.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="title" class="form-label">Judul Pekerjaan / Posisi</label>
                            <input type="text" class="form-control" id="title" name="title" required placeholder="Contoh: Housemaid, Operator Pabrik">
                        </div>
                        <div class="col-md-6">
                            <label for="country_id" class="form-label">Negara Tujuan</label>
                            <select class="form-select" id="country_id" name="country_id" required>
                                <option value="">Pilih Negara</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="salary" class="form-label">Estimasi Gaji (Rp)</label>
                            <input type="number" class="form-control" id="salary" name="salary" required placeholder="Contoh: 5000000">
                        </div>
                        <div class="col-md-6">
                            <label for="contract_type" class="form-label">Jenis Kontrak</label>
                            <select class="form-select" id="contract_type" name="contract_type">
                                <option value="Full Time">Full Time</option>
                                <option value="Part Time">Part Time</option>
                                <option value="Contract">Contract (2 Tahun)</option>
                                <option value="Temporary">Temporary</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="deadline" class="form-label">Batas Pendaftaran</label>
                            <input type="date" class="form-control" id="deadline" name="deadline" value="{{ now()->addMonths(1)->format('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Deskripsi Pekerjaan</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Jelaskan detail pekerjaan..."></textarea>
                        </div>
                        <div class="col-12">
                            <label for="skills" class="form-label">Keahlian (Skill) yang Dibutuhkan</label>
                            <input type="text" class="form-control" id="skills" name="skills" placeholder="Contoh: Memasak, Bahasa Inggris, Merawat Lansia (Pisahkan dengan koma)">
                            <div class="form-text">Masukkan keahlian yang dibutuhkan, pisahkan dengan koma.</div>
                        </div>
                        <div class="col-12">
                            <label for="requirements" class="form-label">Persyaratan Tambahan</label>
                            <textarea class="form-control" id="requirements" name="requirements" rows="3" placeholder="Contoh: Usia max 35 tahun, Sehat jasmani rohani..."></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary px-5 rounded-pill">
                                <i class="fas fa-save me-2"></i> Simpan Lowongan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
