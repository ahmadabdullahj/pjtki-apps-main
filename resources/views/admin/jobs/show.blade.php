@extends('layouts.app')

@section('title', 'Detail Lowongan')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Detail Lowongan: {{ $job->title }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.jobs.index') }}">Jobs</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.jobs.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-container mb-4">
            <h5 class="mb-3">Informasi Pekerjaan</h5>
            <table class="table table-borderless">
                <tr>
                    <th width="30%">Perusahaan</th>
                    <td>{{ $job->company }}</td>
                </tr>
                <tr>
                    <th>Agensi Penyalur</th>
                    <td>{{ $job->agency->company_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Negara Tujuan</th>
                    <td>{{ $job->countryRef->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Gaji</th>
                    <td>Rp {{ number_format($job->salary, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Tipe Kontrak</th>
                    <td>{{ $job->contract_type }}</td>
                </tr>
                <tr>
                    <th>Batas Lamaran</th>
                    <td>{{ $job->deadline ? $job->deadline->format('d M Y') : '-' }}</td>
                </tr>
                <tr>
                    <th>Kuota</th>
                    <td>{{ $job->quota }} Orang</td>
                </tr>
                <tr>
                    <th>Biaya Penerbangan</th>
                    <td>Rp {{ number_format($job->flight_fee, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($job->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
            </table>

            <h5 class="mb-3 mt-4">Deskripsi</h5>
            <p>{!! nl2br(e($job->description)) !!}</p>

            <h5 class="mb-3 mt-4">Persyaratan</h5>
            <p>{!! nl2br(e($job->requirements)) !!}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-container mb-4">
            <h5 class="mb-3">Statistik Pelamar</h5>
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon bg-info-light me-3"><i class="fas fa-users"></i></div>
                <div>
                    <h5 class="mb-0">{{ $job->applications->count() }}</h5>
                    <small class="text-muted">Total Pelamar</small>
                </div>
            </div>
            <a href="{{ route('admin.jobs.edit', $job->id) }}" class="btn btn-warning w-100 mb-2"><i class="fas fa-edit me-2"></i> Edit Lowongan</a>
            
            <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger w-100"><i class="fas fa-trash me-2"></i> Hapus Lowongan</button>
            </form>
        </div>
    </div>
</div>
@endsection
