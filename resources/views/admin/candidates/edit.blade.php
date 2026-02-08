@extends('layouts.app')

@section('title', 'Edit Peserta')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Edit Peserta: {{ $candidate->name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.candidates.index') }}">Peserta</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.candidates.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-container">
            <form action="{{ route('admin.candidates.update', $candidate->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-4 text-center">
                    @if($candidate->avatar)
                        <img src="{{ asset('storage/' . $candidate->avatar) }}" alt="Avatar" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center text-white mb-3" style="width: 120px; height: 120px; font-size: 40px;">
                            {{ substr($candidate->name, 0, 1) }}
                        </div>
                    @endif
                    <div class="w-50 mx-auto">
                        <label for="avatar" class="form-label text-muted small">Ubah Foto Profil</label>
                        <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="avatar" name="avatar" accept="image/*">
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $candidate->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $candidate->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password (Kosongkan jika tidak diubah)</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">No. Telepon</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $candidate->profile->phone ?? '') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for="identity_no" class="form-label">NIK (Nomor Induk Kependudukan)</label>
                        <input type="text" class="form-control @error('identity_no') is-invalid @enderror" id="identity_no" name="identity_no" value="{{ old('identity_no', $candidate->profile->identity_no ?? '') }}" maxlength="16" required>
                        @error('identity_no')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address', $candidate->profile->address ?? '') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="status" class="form-label">Status Akun</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="active" {{ old('status', $candidate->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="pending" {{ old('status', $candidate->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="banned" {{ old('status', $candidate->status) == 'banned' ? 'selected' : '' }}>Banned</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="sales_partner_id" class="form-label">Mitra Sales (Opsional)</label>
                        <select class="form-select @error('sales_partner_id') is-invalid @enderror" id="sales_partner_id" name="sales_partner_id">
                            <option value="">-- Pilih Mitra Sales --</option>
                            @foreach($salesPartners as $partner)
                                <option value="{{ $partner->id }}" {{ old('sales_partner_id', $candidate->participant->sales_partner_id ?? '') == $partner->id ? 'selected' : '' }}>
                                    {{ $partner->company_name ?? $partner->user->name }} ({{ $partner->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('sales_partner_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="voucher_code" class="form-label">Kode Voucher (Opsional)</label>
                        <input type="text" class="form-control @error('voucher_code') is-invalid @enderror" id="voucher_code" name="voucher_code" value="{{ old('voucher_code', $candidate->participant->voucher_code ?? '') }}">
                        @error('voucher_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Update Peserta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nikInput = document.getElementById('identity_no');
    if (nikInput) {
        nikInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
            if (this.value.length !== 16 && this.value.length > 0) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
        
        nikInput.closest('form').addEventListener('submit', function(e) {
            if (nikInput.value.length !== 16) {
                e.preventDefault();
                nikInput.classList.add('is-invalid');
                alert('Nomor KTP harus 16 digit angka.');
                nikInput.focus();
            }
        });
    }
});
</script>
@endsection
