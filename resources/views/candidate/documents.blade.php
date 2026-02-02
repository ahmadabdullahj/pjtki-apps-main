@extends('layouts.landing')

@section('title', 'Dokumen Saya')

@section('content')
<div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark">Dokumen Saya</h2>
            <p class="text-muted">Kelola dokumen penting untuk keperluan lamaran</p>
        </div>
        <button class="btn btn-info text-white fw-bold" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
            <i class="fas fa-upload me-2"></i> Upload Dokumen
        </button>
    </div>

    <div class="row g-4">
        <!-- Required Documents Section -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-star text-warning me-2"></i> Dokumen Wajib</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- KTP -->
                        <div class="col-md-6 col-lg-4">
                            <div class="border rounded p-3 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded p-2 text-secondary">
                                        <i class="fas fa-id-card fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">KTP / Paspor</h6>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.7rem;">Terverifikasi</span>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-link text-muted" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                        <li><a class="dropdown-item" href="#">Lihat</a></li>
                                        <li><a class="dropdown-item" href="#">Perbarui</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- CV/Resume -->
                        <div class="col-md-6 col-lg-4">
                            <div class="border rounded p-3 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded p-2 text-secondary">
                                        <i class="fas fa-file-alt fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">CV / Resume</h6>
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill" style="font-size: 0.7rem;">Perlu Update</span>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-link text-muted" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                        <li><a class="dropdown-item" href="#">Lihat</a></li>
                                        <li><a class="dropdown-item" href="#">Perbarui</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Ijazah -->
                        <div class="col-md-6 col-lg-4">
                            <div class="border rounded p-3 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded p-2 text-secondary">
                                        <i class="fas fa-graduation-cap fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">Ijazah Terakhir</h6>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.7rem;">Belum Upload</span>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-primary rounded-pill">Upload</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Documents -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-folder-open text-info me-2"></i> Dokumen Pendukung</h5>
                </div>
                <div class="card-body">
                    @if(isset($documents) && count($documents) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Dokumen</th>
                                        <th>Tipe</th>
                                        <th>Tanggal Upload</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($documents as $doc)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="fas fa-file-pdf text-danger"></i>
                                                    <span class="fw-medium">{{ $doc->title }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $doc->type }}</td>
                                            <td>{{ $doc->created_at->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge bg-success bg-opacity-10 text-success">Verified</span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-light text-primary"><i class="fas fa-download"></i></button>
                                                <button class="btn btn-sm btn-light text-danger"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">Belum ada dokumen pendukung yang diupload.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadDocumentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Dokumen Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Jenis Dokumen</label>
                        <select class="form-select">
                            <option>Sertifikat Keahlian</option>
                            <option>Kartu Keluarga</option>
                            <option>SKCK</option>
                            <option>Surat Kesehatan</option>
                            <option>Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Dokumen</label>
                        <input type="text" class="form-control" placeholder="Contoh: Sertifikat Bahasa Inggris">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File</label>
                        <input type="file" class="form-control">
                        <div class="form-text">Format: PDF, JPG, PNG. Maks: 2MB</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection