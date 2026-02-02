@extends('layouts.app')

@section('title', 'Penarikan Harian Sales')

@section('content')
<h1 class="mb-4">Pengaturan Penarikan Harian</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.sales.daily_withdrawals.update') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Batas Penarikan Harian (Maksimal)</label>
                <input type="number" name="settings[daily_limit]" class="form-control" 
                    value="{{ $settings->where('key', 'daily_limit')->first()->value ?? '1000000' }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Jam Operasional Penarikan (Mulai)</label>
                <input type="time" name="settings[withdrawal_start_time]" class="form-control" 
                    value="{{ $settings->where('key', 'withdrawal_start_time')->first()->value ?? '08:00' }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Jam Operasional Penarikan (Selesai)</label>
                <input type="time" name="settings[withdrawal_end_time]" class="form-control" 
                    value="{{ $settings->where('key', 'withdrawal_end_time')->first()->value ?? '17:00' }}">
            </div>
            
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="settings[allow_weekend]" id="weekend"
                    {{ ($settings->where('key', 'allow_weekend')->first()->value ?? 0) ? 'checked' : '' }}>
                <label class="form-check-label" for="weekend">Izinkan Penarikan di Akhir Pekan</label>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
