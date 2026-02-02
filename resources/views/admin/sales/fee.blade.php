@extends('layouts.app')

@section('title', 'Atur Fee Sales')

@section('content')
<h1 class="mb-4">Pengaturan Fee Sales</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.sales.fee.update') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Komisi Dasar (%)</label>
                <input type="number" step="0.01" name="settings[default_commission_rate]" class="form-control" 
                    value="{{ $settings->where('key', 'default_commission_rate')->first()->value ?? '10.00' }}">
                <small class="text-muted">Persentase komisi standar untuk setiap transaksi sales.</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Bonus Target (Nominal)</label>
                <input type="number" name="settings[target_bonus]" class="form-control" 
                    value="{{ $settings->where('key', 'target_bonus')->first()->value ?? '0' }}">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
