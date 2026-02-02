@extends('layouts.app')

@section('title', 'Pengaturan Website')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Pengaturan Website</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pengaturan</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <h5 class="mb-4 text-primary">Informasi Umum</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="site_name" class="form-label">Nama Website</label>
                            <input type="text" class="form-control" id="site_name" name="site_name" value="{{ $settings['site_name'] ?? config('app.name') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="site_description" class="form-label">Deskripsi Website</label>
                            <input type="text" class="form-control" id="site_description" name="site_description" value="{{ $settings['site_description'] ?? '' }}">
                        </div>
                    </div>

                    <h5 class="mb-4 mt-4 text-primary">Tampilan</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="site_logo" class="form-label">Logo Website</label>
                            @if(isset($settings['site_logo']))
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo" height="50">
                                </div>
                            @endif
                            <input type="file" class="form-control" id="site_logo" name="site_logo" accept="image/*">
                            <div class="form-text">Format: PNG, JPG. Max: 2MB</div>
                        </div>
                        <div class="col-md-6">
                            <label for="site_favicon" class="form-label">Favicon</label>
                            @if(isset($settings['site_favicon']))
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $settings['site_favicon']) }}" alt="Favicon" height="32">
                                </div>
                            @endif
                            <input type="file" class="form-control" id="site_favicon" name="site_favicon" accept="image/*">
                            <div class="form-text">Format: ICO, PNG. Max: 1MB</div>
                        </div>
                    </div>

                    <h5 class="mb-4 mt-4 text-primary">Kontak</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="contact_email" class="form-label">Email Kontak</label>
                            <input type="email" class="form-control" id="contact_email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label for="contact_phone" class="form-label">Telepon Kontak</label>
                            <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}">
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
