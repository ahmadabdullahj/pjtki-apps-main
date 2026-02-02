@extends('layouts.landing')

@section('title', 'Dokumentasi Agency')

@section('content')
<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu Agency
                    </div>
                    <a href="{{ route('mitra.dashboard') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('mitra.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home me-3 text-primary {{ request()->routeIs('mitra.dashboard') ? 'text-white' : '' }}"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('mitra.profile') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('mitra.profile') ? 'active' : '' }}">
                        <i class="fas fa-building me-3 text-info {{ request()->routeIs('mitra.profile') ? 'text-white' : '' }}"></i>
                        Profil Agency
                    </a>
                    <a href="{{ route('agency.documents') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('agency.documents') ? 'active' : '' }}">
                        <i class="fas fa-folder-open me-3 text-warning {{ request()->routeIs('agency.documents') ? 'text-white' : '' }}"></i>
                        Dokumen Agency
                    </a>
                    <a href="{{ route('agency.candidates.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('agency.candidates.*') ? 'active' : '' }}">
                        <i class="fas fa-users me-3 text-secondary {{ request()->routeIs('agency.candidates.*') ? 'text-white' : '' }}"></i>
                        Data Kandidat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-folder-open me-2"></i> Dokumentasi Agency</h5>
                <button class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-cloud-upload-alt me-2"></i> Upload Dokumen
                </button>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0 bg-info bg-opacity-10 rounded-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Unggah dokumen legalitas agency, surat izin rekrutmen, dan perjanjian kerjasama (PKS) untuk verifikasi.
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
                                            <h6 class="fw-bold mb-0 text-dark">SIUP Agency</h6>
                                            <small class="text-muted">PDF • 1.2 MB</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Legalitas</td>
                                <td>{{ now()->subDays(10)->format('d M Y') }}</td>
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
                                            <h6 class="fw-bold mb-0 text-dark">Foto Kantor Depan</h6>
                                            <small class="text-muted">JPG • 3.5 MB</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Fasilitas</td>
                                <td>{{ now()->subDays(5)->format('d M Y') }}</td>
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
                                            <h6 class="fw-bold mb-0 text-dark">Draft PKS 2024</h6>
                                            <small class="text-muted">PDF • 500 KB</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Kontrak</td>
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
