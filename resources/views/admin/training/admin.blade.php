@extends('layouts.app')

@section('title', 'Manager Administrasi')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Manager Administrasi</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.training.dashboard') }}">Training Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Administrasi</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.training.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Berkas Peserta</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Status Administrasi</th>
                            <th>Nomor Identitas</th>
                            <th>Jumlah Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($participants as $p)
                            @php
                                $profile = $profiles->get($p->user_id);
                                $detail = $details->get($p->user_id);
                                $docs = $detail && is_array($detail->documents_uploaded) ? count($detail->documents_uploaded) : 0;
                                $adminStatus = $profile && $profile->identity_no ? 'Lengkap' : 'Belum Lengkap';
                            @endphp
                            <tr>
                                <td>{{ $p->name }}</td>
                                <td>{{ $adminStatus }}</td>
                                <td>{{ $profile->identity_no ?? '-' }}</td>
                                <td>{{ $docs }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">Belum ada data peserta</td></tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $participants->links() }}
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Surat Perjanjian & Upload</h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Upload Dokumen</label>
                        <input type="file" class="form-control">
                    </div>
                    <button type="button" class="btn btn-primary w-100" disabled>Unggah</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
