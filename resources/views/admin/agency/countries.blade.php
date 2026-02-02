@extends('layouts.app')

@section('title', 'Daftar Negara Tujuan')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Daftar Negara Tujuan</h1>
        <p class="text-muted">Kelola daftar negara tujuan penempatan kerja.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCountryModal">
        <i class="fas fa-plus me-2"></i> Tambah Negara
    </button>
</div>

<div class="card-container">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Negara</th>
                    <th>Mata Uang</th>
                    <th>Syarat Visa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($countries as $country)
                <tr>
                    <td><span class="badge bg-secondary">{{ strtoupper($country->code) }}</span></td>
                    <td class="fw-bold">{{ $country->name }}</td>
                    <td>{{ $country->currency }}</td>
                    <td>{{ Str::limit($country->visa_requirements, 50) }}</td>
                    <td>
                        <form action="{{ route('admin.agency.countries.destroy', $country->id) }}" method="POST" onsubmit="return confirm('Hapus negara ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Belum ada data negara.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Negara -->
<div class="modal fade" id="addCountryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Negara Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.agency.countries.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Negara</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Negara (ISO)</label>
                        <input type="text" name="code" class="form-control" placeholder="ID, JP, MY" required maxlength="3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mata Uang</label>
                        <input type="text" name="currency" class="form-control" placeholder="IDR, JPY, MYR">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Persyaratan Visa</label>
                        <textarea name="visa_requirements" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
