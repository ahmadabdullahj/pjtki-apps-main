@extends('layouts.app')

@section('title', 'Edit Pelatihan')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Edit Pelatihan: {{ $training->title }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.trainings.index') }}">Trainings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card-container">
            <form action="{{ route('admin.trainings.update', $training->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Judul Pelatihan</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $training->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="training_center_id" class="form-label">LPK / Penyelenggara</label>
                        <select class="form-select @error('training_center_id') is-invalid @enderror" id="training_center_id" name="training_center_id" required>
                            <option value="">Pilih LPK...</option>
                            @foreach($centers as $center)
                                <option value="{{ $center->id }}" {{ old('training_center_id', $training->training_center_id) == $center->id ? 'selected' : '' }}>{{ $center->institution_name }}</option>
                            @endforeach
                        </select>
                        @error('training_center_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Gambar Background (Opsional)</label>
                    @if($training->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $training->image) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px">
                        </div>
                    @endif
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                    <div class="form-text">Format: JPG, PNG, GIF. Maks: 2MB.</div>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="category" class="form-label">Kategori</label>
                        <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', $training->category) }}" required>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="level" class="form-label">Level (1-5)</label>
                        <input type="number" class="form-control @error('level') is-invalid @enderror" id="level" name="level" value="{{ old('level', $training->level) }}" min="1" max="5" required>
                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="method" class="form-label">Metode</label>
                        <select class="form-select @error('method') is-invalid @enderror" id="method" name="method" required>
                            <option value="offline" {{ old('method', $training->method) == 'offline' ? 'selected' : '' }}>Offline</option>
                            <option value="online" {{ old('method', $training->method) == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="hybrid" {{ old('method', $training->method) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                        @error('method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="fee" class="form-label">Biaya (IDR)</label>
                        <input type="number" class="form-control @error('fee') is-invalid @enderror" id="fee" name="fee" value="{{ old('fee', $training->fee) }}" required>
                        @error('fee')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="quota" class="form-label">Kuota Peserta</label>
                        <input type="number" class="form-control @error('quota') is-invalid @enderror" id="quota" name="quota" value="{{ old('quota', $training->quota) }}" min="0" required>
                        <div class="form-text">Masukkan 0 untuk tidak terbatas.</div>
                        @error('quota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', $training->start_date ? $training->start_date->format('Y-m-d') : '') }}" required>
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="duration" class="form-label">Durasi</label>
                        <input type="text" class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration', $training->duration) }}" required>
                        @error('duration')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="instructor" class="form-label">Instruktur</label>
                    <input type="text" class="form-control @error('instructor') is-invalid @enderror" id="instructor" name="instructor" value="{{ old('instructor', $training->instructor) }}" required>
                    @error('instructor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $training->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="syllabus" class="form-label">Silabus</label>
                    <textarea class="form-control @error('syllabus') is-invalid @enderror" id="syllabus" name="syllabus" rows="4" required>{{ old('syllabus', $training->syllabus) }}</textarea>
                    @error('syllabus')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="link" class="form-label">Link (URL)</label>
                    <input type="url" class="form-control @error('link') is-invalid @enderror" id="link" name="link" value="{{ old('link', $training->link) }}" placeholder="https://example.com">
                    @error('link')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $training->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Aktifkan Pelatihan ini</label>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Update Pelatihan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
