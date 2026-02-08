@extends('layouts.landing')

@section('title', 'Dokumen Saya')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-dark">Dokumen Saya</h2>
                <p class="text-muted">Kelola dokumen penting untuk keperluan lamaran</p>
            </div>
            <button class="btn btn-info text-white fw-bold" onclick="openUploadModal('supporting')">
                <i class="fas fa-upload me-2"></i> Upload Dokumen
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @php
            $ktp = $documents->where('type', 'ktp')->first();
            $cv = $documents->where('type', 'cv')->first();
            $ijazah = $documents->where('type', 'ijazah')->first();
            $supporting = $documents->whereNotIn('type', ['ktp', 'cv', 'ijazah']);
        @endphp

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
                                            @if($ktp)
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.7rem;">{{ ucfirst($ktp->status) }}</span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.7rem;">Belum Upload</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if($ktp)
                                        <div class="dropdown">
                                            <button class="btn btn-link text-muted" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                                <li><a class="dropdown-item" href="{{ Storage::url($ktp->file_path) }}" target="_blank">Lihat</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="openEditModal({{ $ktp->id }}, '{{ $ktp->title }}', '{{ $ktp->description }}')">Perbarui</a></li>
                                                <li>
                                                    <form action="{{ route('candidate.documents.destroy', $ktp->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus dokumen ini?')">Hapus</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    @else
                                        <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="openUploadModal('ktp', 'KTP / Paspor')">Upload</button>
                                    @endif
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
                                            @if($cv)
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.7rem;">{{ ucfirst($cv->status) }}</span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.7rem;">Belum Upload</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if($cv)
                                        <div class="dropdown">
                                            <button class="btn btn-link text-muted" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                                <li><a class="dropdown-item" href="{{ Storage::url($cv->file_path) }}" target="_blank">Lihat</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="openEditModal({{ $cv->id }}, '{{ $cv->title }}', '{{ $cv->description }}')">Perbarui</a></li>
                                                <li>
                                                    <form action="{{ route('candidate.documents.destroy', $cv->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus dokumen ini?')">Hapus</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    @else
                                        <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="openUploadModal('cv', 'CV / Resume')">Upload</button>
                                    @endif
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
                                            @if($ijazah)
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.7rem;">{{ ucfirst($ijazah->status) }}</span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.7rem;">Belum Upload</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if($ijazah)
                                        <div class="dropdown">
                                            <button class="btn btn-link text-muted" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                                <li><a class="dropdown-item" href="{{ Storage::url($ijazah->file_path) }}" target="_blank">Lihat</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="openEditModal({{ $ijazah->id }}, '{{ $ijazah->title }}', '{{ $ijazah->description }}')">Perbarui</a></li>
                                                <li>
                                                    <form action="{{ route('candidate.documents.destroy', $ijazah->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus dokumen ini?')">Hapus</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    @else
                                        <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="openUploadModal('ijazah', 'Ijazah Terakhir')">Upload</button>
                                    @endif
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
                        @if($supporting->count() > 0)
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
                                        @foreach($supporting as $doc)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="fas fa-file-pdf text-danger"></i>
                                                        <span class="fw-medium">{{ $doc->title }}</span>
                                                    </div>
                                                </td>
                                                <td>{{ ucfirst($doc->type) }}</td>
                                                <td>{{ $doc->created_at->format('d M Y') }}</td>
                                                <td>
                                                    <span class="badge bg-success bg-opacity-10 text-success">{{ ucfirst($doc->status) }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="btn btn-sm btn-light text-primary"><i class="fas fa-download"></i></a>
                                                    <button class="btn btn-sm btn-light text-warning" onclick="openEditModal({{ $doc->id }}, '{{ $doc->title }}', '{{ $doc->description }}')"><i class="fas fa-edit"></i></button>
                                                    <form action="{{ route('candidate.documents.destroy', $doc->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i></button>
                                                    </form>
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
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadDocumentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalTitle">Upload Dokumen Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('candidate.documents.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="type" id="uploadType">
                        
                        <div class="mb-3" id="typeSelectDiv">
                            <label class="form-label">Jenis Dokumen</label>
                            <select class="form-select" name="type_select" id="typeSelect" onchange="updateTypeInput(this.value)">
                                <option value="sertifikat">Sertifikat Keahlian</option>
                                <option value="kk">Kartu Keluarga</option>
                                <option value="skck">SKCK</option>
                                <option value="kesehatan">Surat Kesehatan</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Judul Dokumen</label>
                            <input type="text" class="form-control" name="title" id="uploadTitle" placeholder="Contoh: Sertifikat Bahasa Inggris" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Deskripsi (Opsional)</label>
                            <textarea class="form-control" name="description" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File</label>
                            <input type="file" class="form-control" name="file" required>
                            <div class="form-text">Format: PDF, JPG, PNG. Maks: 2MB</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Upload</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editDocumentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Perbarui Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Judul Dokumen</label>
                            <input type="text" class="form-control" name="title" id="editTitle" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi (Opsional)</label>
                            <textarea class="form-control" name="description" id="editDescription" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File Baru (Opsional)</label>
                            <input type="file" class="form-control" name="file">
                            <div class="form-text">Biarkan kosong jika tidak ingin mengubah file.</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openUploadModal(type, title = '') {
        const modal = new bootstrap.Modal(document.getElementById('uploadDocumentModal'));
        const typeInput = document.getElementById('uploadType');
        const titleInput = document.getElementById('uploadTitle');
        const typeSelectDiv = document.getElementById('typeSelectDiv');
        const modalTitle = document.getElementById('uploadModalTitle');

        if (['ktp', 'cv', 'ijazah'].includes(type)) {
            typeInput.value = type;
            titleInput.value = title;
            titleInput.readOnly = true;
            typeSelectDiv.style.display = 'none';
            modalTitle.innerText = 'Upload ' + title;
        } else {
            typeInput.value = document.getElementById('typeSelect').value;
            titleInput.value = '';
            titleInput.readOnly = false;
            typeSelectDiv.style.display = 'block';
            modalTitle.innerText = 'Upload Dokumen Pendukung';
        }

        modal.show();
    }

    function updateTypeInput(val) {
        document.getElementById('uploadType').value = val;
    }

    function openEditModal(id, title, description) {
        const modal = new bootstrap.Modal(document.getElementById('editDocumentModal'));
        const form = document.getElementById('editForm');
        const titleInput = document.getElementById('editTitle');
        const descInput = document.getElementById('editDescription');

        // Use a placeholder ID that we replace with the actual ID
        // This avoids the "Missing required parameter" error in Laravel
        var urlTemplate = "{{ route('candidate.documents.update', '999999') }}";
        form.action = urlTemplate.replace('999999', id);
        
        titleInput.value = title;
        descInput.value = description || '';

        modal.show();
    }
</script>
@endpush
@endsection
