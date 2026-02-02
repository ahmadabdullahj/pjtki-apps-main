@extends('layouts.app')

@section('title', 'Edit Mitra LPK')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.training.list') }}" class="text-decoration-none"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Mitra LPK: {{ $lpk->institution_name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.training.update', $lpk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4 text-center">
                @if($lpk->logo)
                    <img src="{{ asset('storage/' . $lpk->logo) }}" alt="Logo" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                @else
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center text-white mb-3" style="width: 120px; height: 120px; font-size: 40px;">
                        {{ substr($lpk->institution_name, 0, 1) }}
                    </div>
                @endif
                <div class="w-50 mx-auto">
                    <label for="logo" class="form-label text-muted small">Ubah Logo</label>
                    <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept="image/*">
                    @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="institution_name" class="form-label">Nama Institusi / LPK</label>
                    <input type="text" class="form-control @error('institution_name') is-invalid @enderror" id="institution_name" name="institution_name" value="{{ old('institution_name', $lpk->institution_name) }}" required>
                    @error('institution_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="accreditation" class="form-label">Akreditasi</label>
                    <input type="text" class="form-control @error('accreditation') is-invalid @enderror" id="accreditation" name="accreditation" value="{{ old('accreditation', $lpk->accreditation) }}">
                    @error('accreditation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Alamat</label>
                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address', $lpk->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $lpk->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="active" {{ (old('status', $lpk->status) == 'active' || old('status', $lpk->status) == 'verified') ? 'selected' : '' }}>Active / Verified</option>
                    <option value="pending" {{ old('status', $lpk->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ old('status', $lpk->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Update LPK</button>
            </div>
        </form>
    </div>
</div>
@endsection
