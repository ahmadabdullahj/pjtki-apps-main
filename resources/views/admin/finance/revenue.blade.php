@extends('layouts.app')

@section('title', 'Revenue Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Revenue Report</h1>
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
                        <th>Source (User)</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($revenues as $revenue)
                    <tr>
                        <td>{{ $revenue->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $revenue->type }} - {{ $revenue->reference_type ?? 'N/A' }}</td>
                        <td>{{ $revenue->payer->name ?? 'System' }}</td>
                        <td class="text-success">Rp {{ number_format($revenue->amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">No revenue data found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $revenues->links() }}
    </div>
</div>
@endsection
