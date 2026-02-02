@extends('layouts.app')

@section('title', 'System Payment (Payout)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>System Payment (Payout Management)</h1>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payouts as $payout)
                    <tr>
                        <td>{{ $payout->created_at->format('d M Y') }}</td>
                        <td>{{ $payout->user->name ?? 'Unknown' }}</td>
                        <td>Rp {{ number_format($payout->amount, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $payout->status == 'approved' || $payout->status == 'paid' ? 'success' : ($payout->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($payout->status) }}
                            </span>
                        </td>
                        <td>
                            @if($payout->status == 'pending')
                            <form action="{{ route('admin.finance.payout.approve', $payout->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success" onclick="return confirm('Approve payment?')">Approve</button>
                            </form>
                            <form action="{{ route('admin.finance.payout.reject', $payout->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Reject payment?')">Reject</button>
                            </form>
                            @else
                            <span class="text-muted">Processed</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No payout requests found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $payouts->links() }}
    </div>
</div>
@endsection
