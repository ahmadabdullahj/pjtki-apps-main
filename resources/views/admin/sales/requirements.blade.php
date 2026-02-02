@extends('layouts.app')

@section('title', 'Persyaratan Sales')

@section('content')
<h1 class="mb-4">Custom Persyaratan Sales</h1>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">Tambah Persyaratan Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.sales.requirements.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Judul Persyaratan</label>
                        <input type="text" class="form-control" name="title" required placeholder="Contoh: KTP">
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
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Persyaratan</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Wajib</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requirements as $req)
                        <tr>
                            <td>
                                <strong>{{ $req->value }}</strong><br>
                                <small class="text-muted">{{ $req->description }}</small>
                            </td>
                            <td><span class="badge bg-secondary">{{ $req->type }}</span></td>
                            <td>
                                @if($req->is_mandatory)
                                    <span class="badge bg-danger">Wajib</span>
                                @else
                                    <span class="badge bg-info">Opsional</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.sales.requirements.destroy', $req->id) }}" method="POST" onsubmit="return confirm('Hapus persyaratan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
