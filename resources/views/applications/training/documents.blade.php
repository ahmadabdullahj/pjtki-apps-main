@extends('layouts.landing')

@section('title', 'Dokumentasi Lembaga Pelatihan')

@section('content')
<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu LPK
                    </div>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('mitra.profile') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('mitra.profile') ? 'active' : '' }}">
                        <i class="fas fa-building me-3 text-primary {{ request()->routeIs('mitra.profile') ? 'text-white' : '' }}"></i>
                        Profil Perusahaan
                    </a>
                    <a href="{{ route('mitra.documents') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('mitra.documents') ? 'active' : '' }}">
                        <i class="fas fa-file-alt me-3 text-info {{ request()->routeIs('mitra.documents') ? 'text-white' : '' }}"></i>
                        Dokumentasi
                    </a>
                    <a href="{{ route('training.programs') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('training.programs*') ? 'active' : '' }}">
                        <i class="fas fa-book me-3 text-secondary"></i>
                        Program Pelatihan
                    </a>
                    <a href="{{ route('training.candidates.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('training.candidates.index') ? 'active' : '' }}">
                        <i class="fas fa-users me-3 text-secondary"></i>
                        Data Peserta
                    </a>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action d-flex align-items-center text-danger">
                        <i class="fas fa-arrow-left me-3"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-folder-open me-2"></i> Dokumentasi Lembaga Pelatihan</h5>
                <button class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-cloud-upload-alt me-2"></i> Upload Dokumen
                </button>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0 bg-info bg-opacity-10 rounded-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Unggah dokumen legalitas dan pendukung lembaga pelatihan Anda untuk verifikasi dan kredibilitas.
                </div>

                <div class="table-responsive mt-4">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="border-0 ps-4 rounded-start">Nama Dokumen</th>
                                <th class="border-0">Tipe</th>
                                <th class="border-0">Tanggal Upload</th>
                                <th class="border-0">Status</th>
                                <th class="border-0 text-end rounded-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded p-2 me-3">
                                            <i class="fas fa-file-pdf fa-lg"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">Izin Operasional LPK</h6>
                                            <small class="text-muted">PDF • 2.4 MB</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Legalitas</td>
                                <td>{{ now()->subDays(5)->format('d M Y') }}</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success">Terverifikasi</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-light text-primary me-1"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-light text-danger"><i class="fas fa-trash-alt"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                                            <i class="fas fa-file-image fa-lg"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">Foto Fasilitas Ruang Kelas</h6>
                                            <small class="text-muted">JPG • 1.8 MB</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Sarana Prasarana</td>
                                <td>{{ now()->subDays(2)->format('d M Y') }}</td>
                                <td><span class="badge bg-warning bg-opacity-10 text-warning">Menunggu Review</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-light text-primary me-1"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-light text-danger"><i class="fas fa-trash-alt"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded p-2 me-3">
                                            <i class="fas fa-file-pdf fa-lg"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">Kurikulum Pelatihan 2024</h6>
                                            <small class="text-muted">PDF • 5.1 MB</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Kurikulum</td>
                                <td>{{ now()->format('d M Y') }}</td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary">Draft</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-light text-primary me-1"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-light text-danger"><i class="fas fa-trash-alt"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
