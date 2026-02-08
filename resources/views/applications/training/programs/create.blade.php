@extends('layouts.landing')

@section('title', 'Tambah Program Pelatihan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('training.programs') }}">Program Pelatihan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Baru</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-plus-circle me-2"></i> Tambah Program Pelatihan Baru</h5>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('training.programs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row g-4">
                        <!-- Informasi Dasar -->
                        <div class="col-12">
                            <h6 class="text-secondary fw-bold border-bottom pb-2 mb-3">Informasi Dasar</h6>
                        </div>

                        <div class="col-md-8">
                            <label for="title" class="form-label fw-bold">Judul Program</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Pelatihan Bahasa Jepang N4 Intensif" required>
                        </div>

                        <div class="col-md-4">
                            <label for="category" class="form-label fw-bold">Kategori</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="" selected disabled>Pilih Kategori</option>
                                <option value="Bahasa" {{ old('category') == 'Bahasa' ? 'selected' : '' }}>Bahasa</option>
                                <option value="Manufaktur" {{ old('category') == 'Manufaktur' ? 'selected' : '' }}>Manufaktur</option>
                                <option value="Konstruksi" {{ old('category') == 'Konstruksi' ? 'selected' : '' }}>Konstruksi</option>
                                <option value="Perawat/Caregiver" {{ old('category') == 'Perawat/Caregiver' ? 'selected' : '' }}>Perawat/Caregiver</option>
                                <option value="Pertanian" {{ old('category') == 'Pertanian' ? 'selected' : '' }}>Pertanian</option>
                                <option value="Hospitality" {{ old('category') == 'Hospitality' ? 'selected' : '' }}>Hospitality</option>
                                <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-bold">Deskripsi Singkat</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Jelaskan secara singkat tentang program ini..." required>{{ old('description') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label fw-bold">Gambar Background (Opsional)</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Maks: 2MB. Gambar akan ditampilkan pada kartu pelatihan.</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Detail Pelaksanaan -->
                        <div class="col-12 mt-4">
                            <h6 class="text-secondary fw-bold border-bottom pb-2 mb-3">Detail Pelaksanaan</h6>
                        </div>

                        <div class="col-md-4">
                            <label for="method" class="form-label fw-bold">Metode Pelatihan</label>
                            <select class="form-select" id="method" name="method" required>
                                <option value="offline" {{ old('method') == 'offline' ? 'selected' : '' }}>Offline (Tatap Muka)</option>
                                <option value="online" {{ old('method') == 'online' ? 'selected' : '' }}>Online (Daring)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="duration" class="form-label fw-bold">Durasi</label>
                            <input type="text" class="form-control" id="duration" name="duration" value="{{ old('duration') }}" placeholder="Contoh: 3 Bulan / 12 Minggu" required>
                        </div>

                        <div class="col-md-4">
                            <label for="quota" class="form-label fw-bold">Kuota Peserta</label>
                            <input type="number" class="form-control" id="quota" name="quota" value="{{ old('quota') }}" placeholder="Contoh: 20" min="0" required>
                        </div>

                        <div class="col-md-4">
                            <label for="start_date" class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="instructor" class="form-label fw-bold">Instruktur / Pengajar</label>
                            <input type="text" class="form-control" id="instructor" name="instructor" value="{{ old('instructor') }}" placeholder="Nama Instruktur Utama" required>
                        </div>

                        <div class="col-md-6">
                            <label for="fee" class="form-label fw-bold">Biaya Pelatihan (Rp)</label>
                            <input type="number" class="form-control" id="fee" name="fee" value="{{ old('fee') }}" placeholder="Contoh: 5000000" min="0" required>
                        </div>

                        <div class="col-md-6">
                            <label for="level" class="form-label fw-bold">Level / Tingkatan</label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="1" {{ old('level') == 1 ? 'selected' : '' }}>Level 1 (Pemula)</option>
                                <option value="2" {{ old('level') == 2 ? 'selected' : '' }}>Level 2 (Dasar)</option>
                                <option value="3" {{ old('level') == 3 ? 'selected' : '' }}>Level 3 (Menengah)</option>
                                <option value="4" {{ old('level') == 4 ? 'selected' : '' }}>Level 4 (Lanjutan)</option>
                                <option value="5" {{ old('level') == 5 ? 'selected' : '' }}>Level 5 (Ahli)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="level" class="form-label fw-bold">Level / Tingkat Kesulitan (1-5)</label>
                            <div class="d-flex align-items-center">
                                <input type="range" class="form-range flex-grow-1 me-3" id="level" name="level" min="1" max="5" value="{{ old('level', 1) }}" oninput="document.getElementById('levelVal').innerText = this.value">
                                <span class="badge bg-primary rounded-pill" id="levelVal">{{ old('level', 1) }}</span>
                            </div>
                        </div>

                        <!-- Biaya & Kurikulum -->
                        <div class="col-12 mt-4">
                            <h6 class="text-secondary fw-bold border-bottom pb-2 mb-3">Biaya & Kurikulum</h6>
                        </div>

                        <div class="col-md-6">
                            <label for="fee" class="form-label fw-bold">Biaya Program (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">Rp</span>
                                <input type="number" class="form-control border-start-0 ps-0" id="fee" name="fee" value="{{ old('fee') }}" placeholder="0" required>
                            </div>
                            <div class="form-text">Masukkan angka saja tanpa titik/koma.</div>
                        </div>

                        <div class="col-12">
                            <label for="syllabus" class="form-label fw-bold">Silabus / Materi (Opsional)</label>
                            <textarea class="form-control" id="syllabus" name="syllabus" rows="5" placeholder="Rincian materi yang akan dipelajari...">{{ old('syllabus') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label for="link" class="form-label fw-bold">Link (URL)</label>
                            <input type="url" class="form-control" id="link" name="link" value="{{ old('link') }}" placeholder="https://example.com">
                        </div>

                        <div class="col-12 mt-5 d-flex justify-content-end gap-2">
                            <a href="{{ route('training.programs') }}" class="btn btn-light btn-lg px-4 rounded-pill">Batal</a>
                            <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
                                <i class="fas fa-save me-2"></i> Simpan Program
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
