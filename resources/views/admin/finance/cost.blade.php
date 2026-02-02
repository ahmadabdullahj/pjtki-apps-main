@extends('layouts.app')

@section('title', 'Cost / Pengeluaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Cost / Pengeluaran</h1>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Recipient</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($costs as $cost)
                    <tr>
                        <td>{{ $cost->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $cost->type }}</td>
                        <td>{{ $cost->recipient->name ?? 'External' }}</td>
                        <td class="text-danger">Rp {{ number_format($cost->amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">No cost records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $costs->links() }}
    </div>
</div>
@endsection
