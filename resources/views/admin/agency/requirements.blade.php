@extends('layouts.app')

@section('title', 'Custom Persyaratan Agensi')

@section('content')
<div class="page-header">
    <h1>Custom Persyaratan Agensi</h1>
    <p class="text-muted">Kelola persyaratan tambahan yang harus dipenuhi oleh mitra agensi.</p>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card-container mb-4">
            <h5 class="mb-3">Tambah Persyaratan</h5>
            <form action="{{ route('admin.agency.requirements.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul Persyaratan</label>
                    <input type="text" class="form-control" name="title" required placeholder="Contoh: Sertifikat ISO">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipe Input</label>
                    <select class="form-select" name="type">
                        <option value="file">Upload File (PDF/JPG)</option>
                        <option value="text">Teks Pendek</option>
                        <option value="checkbox">Checkbox (Ya/Tidak)</option>
                    </select>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_mandatory" id="is_mandatory" checked>
                    <label class="form-check-label" for="is_mandatory">Wajib Diisi</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Tambah</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card-container">
            <h5 class="mb-3">Daftar Persyaratan Aktif</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Persyaratan</th>
                            <th>Tipe</th>
                            <th>Wajib</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Mock Data if empty --}}
                        @forelse($requirements ?? [] as $req)
                        <tr>
                            <td>{{ $req->key }}</td>
                            <td>{{ $req->type }}</td>
                            <td>
                                @if($req->is_mandatory)
                                    <span class="badge bg-danger">Wajib</span>
                                @else
                                    <span class="badge bg-secondary">Opsional</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada persyaratan kustom.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
