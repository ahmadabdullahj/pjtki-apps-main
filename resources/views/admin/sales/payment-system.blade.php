@extends('layouts.app')

@section('title', 'Sistem Pembayaran Sales')

@section('content')
<h1 class="mb-4">Sistem Pembayaran Sales</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.sales.payment_system.update') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Metode Pembayaran Diizinkan</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="settings[enable_bank_transfer]" id="bank" 
                        {{ ($settings->where('key', 'enable_bank_transfer')->first()->value ?? 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="bank">Transfer Bank</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="settings[enable_ewallet]" id="ewallet"
                        {{ ($settings->where('key', 'enable_ewallet')->first()->value ?? 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="ewallet">E-Wallet (OVO, GoPay, Dana)</label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Minimum Payout</label>
                <input type="number" name="settings[min_payout]" class="form-control" 
                    value="{{ $settings->where('key', 'min_payout')->first()->value ?? '50000' }}">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
