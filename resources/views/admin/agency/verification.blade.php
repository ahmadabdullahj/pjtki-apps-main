@extends('layouts.app')

@section('title', 'Verifikasi Agensi')

@section('content')
<div class="page-header">
    <h1>Verifikasi Agensi Baru</h1>
    <p class="text-muted">Daftar agensi yang menunggu persetujuan.</p>
</div>

<div class="card-container">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama Agensi</th>
                    <th>Dokumen</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agencies as $agency)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $agency->company_name }}</div>
                        <small class="text-muted">{{ $agency->license_number }}</small>
                        <div class="small text-muted mt-1"><i class="fas fa-map-marker-alt me-1"></i> {{ Str::limit($agency->address, 50) }}</div>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-file-alt me-1"></i> Lihat Dokumen</button>
                    </td>
                    <td>{{ $agency->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <form action="{{ route('admin.agencies.update', $agency->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="verified">
                                <input type="hidden" name="company_name" value="{{ $agency->company_name }}">
                                <input type="hidden" name="license_number" value="{{ $agency->license_number }}">
                                <input type="hidden" name="description" value="{{ $agency->description }}">
                                <input type="hidden" name="address" value="{{ $agency->address }}">
                                <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check me-1"></i> Setujui</button>
                            </form>
                            <form action="{{ route('admin.agencies.update', $agency->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="rejected">
                                <input type="hidden" name="company_name" value="{{ $agency->company_name }}">
                                <input type="hidden" name="license_number" value="{{ $agency->license_number }}">
                                <input type="hidden" name="description" value="{{ $agency->description }}">
                                <input type="hidden" name="address" value="{{ $agency->address }}">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-times me-1"></i> Tolak</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4">Tidak ada permintaan verifikasi baru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
