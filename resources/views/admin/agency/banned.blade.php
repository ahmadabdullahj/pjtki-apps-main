@extends('layouts.app')

@section('title', 'Agensi Banned / Ditolak')

@section('content')
<div class="page-header">
    <h1>Daftar Agensi Banned</h1>
    <p class="text-muted">Agensi yang telah diblokir atau ditolak verifikasinya.</p>
</div>

<div class="card-container">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama Agensi</th>
                    <th>Penanggung Jawab</th>
                    <th>Alasan</th>
                    <th>Tanggal Banned</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agencies as $agency)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $agency->company_name }}</div>
                        <small class="text-muted">{{ $agency->license_number }}</small>
                    </td>
                    <td>
                        <div>{{ $agency->user->name ?? 'User Unknown' }}</div>
                        <small class="text-muted">{{ $agency->user->email ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="text-danger">Melanggar Syarat & Ketentuan</span>
                    </td>
                    <td>{{ $agency->updated_at->format('d M Y') }}</td>
                    <td>
                        <form action="{{ route('admin.agencies.update', $agency->id) }}" method="POST" onsubmit="return confirm('Pulihkan agensi ini?');">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="verified">
                            <input type="hidden" name="company_name" value="{{ $agency->company_name }}">
                            <input type="hidden" name="license_number" value="{{ $agency->license_number }}">
                            <input type="hidden" name="description" value="{{ $agency->description }}">
                            <input type="hidden" name="address" value="{{ $agency->address }}">
                            <button type="submit" class="btn btn-sm btn-outline-success"><i class="fas fa-undo me-1"></i> Pulihkan</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Tidak ada agensi yang dibanned.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
