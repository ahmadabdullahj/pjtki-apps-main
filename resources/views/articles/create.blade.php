@extends('layouts.app')

@section('title', 'Buat Artikel Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.articles.index') }}">Artikel</a></li>
                <li class="breadcrumb-item active" aria-current="page">Buat Baru</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-pen-nib me-2"></i> Tulis Artikel Baru</h5>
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

                <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row g-4">
                        <div class="col-md-8">
                            <label for="title" class="form-label fw-bold">Judul Artikel</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="Judul yang menarik..." required>
                        </div>

                        <div class="col-md-4">
                            <label for="category" class="form-label fw-bold">Kategori</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="" selected disabled>Pilih Kategori</option>
                                <option value="Berita" {{ old('category') == 'Berita' ? 'selected' : '' }}>Berita</option>
                                <option value="Tips & Trik" {{ old('category') == 'Tips & Trik' ? 'selected' : '' }}>Tips & Trik</option>
                                <option value="Kisah Sukses" {{ old('category') == 'Kisah Sukses' ? 'selected' : '' }}>Kisah Sukses</option>
                                <option value="Pengumuman" {{ old('category') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                <option value="Event" {{ old('category') == 'Event' ? 'selected' : '' }}>Event</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="excerpt" class="form-label fw-bold">Kutipan Singkat (Excerpt)</label>
                            <textarea class="form-control" id="excerpt" name="excerpt" rows="3" placeholder="Ringkasan singkat artikel untuk ditampilkan di list..." required>{{ old('excerpt') }}</textarea>
                            <div class="form-text">Akan ditampilkan di halaman depan sebagai preview.</div>
                        </div>

                        <div class="col-12">
                            <label for="content" class="form-label fw-bold">Konten Lengkap</label>
                            <textarea class="form-control" id="content" name="content" rows="10" placeholder="Tulis konten artikel di sini..." required>{{ old('content') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label fw-bold">Gambar Utama</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">Format: JPG, PNG. Maks: 2MB.</div>
                        </div>

                        <div class="col-12 mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.articles.index') }}" class="btn btn-light btn-lg px-4 rounded-pill">Batal</a>
                            <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
                                <i class="fas fa-save me-2"></i> Terbitkan Artikel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
