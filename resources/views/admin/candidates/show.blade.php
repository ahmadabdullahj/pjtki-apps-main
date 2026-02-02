@extends('layouts.app')

@section('title', 'Detail Peserta')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Detail Peserta: {{ $candidate->name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.candidates.index') }}">Peserta</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.candidates.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card-container text-center">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($candidate->name) }}&size=128" class="rounded-circle mb-3" alt="Avatar">
            <h4>{{ $candidate->name }}</h4>
            <p class="text-muted">{{ $candidate->email }}</p>
            <div class="mb-3">
                @if($candidate->status == 'active')
                    <span class="badge bg-success">Active</span>
                @elseif($candidate->status == 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @else
                    <span class="badge bg-secondary">{{ ucfirst($candidate->status) }}</span>
                @endif
            </div>
            <a href="{{ route('admin.candidates.edit', $candidate->id) }}" class="btn btn-primary w-100"><i class="fas fa-edit me-2"></i> Edit Profil</a>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card-container">
            <h5 class="mb-3">Informasi Pribadi</h5>
            <table class="table table-borderless">
                <tr>
                    <th width="30%">ID User</th>
                    <td>#{{ $candidate->id }}</td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>{{ $candidate->profile->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $candidate->profile->address ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td>{{ $candidate->participant->birth_date ? $candidate->participant->birth_date->format('d M Y') : '-' }}</td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>{{ $candidate->participant->gender ? ucfirst($candidate->participant->gender) : '-' }}</td>
                </tr>
            </table>

            <h5 class="mb-3 mt-4">Informasi Tambahan</h5>
            <table class="table table-borderless">
                 <tr>
                    <th width="30%">Negara Tujuan</th>
                    <td>{{ $candidate->candidateDetail->preferred_countries[0] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Keahlian</th>
                    <td>
                        @if(isset($candidate->candidateDetail->skills) && is_array($candidate->candidateDetail->skills))
                            @foreach($candidate->candidateDetail->skills as $skill)
                                <span class="badge bg-info text-dark me-1">{{ $skill }}</span>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
