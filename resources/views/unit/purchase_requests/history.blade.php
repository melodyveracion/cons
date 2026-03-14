@extends('unit.layout')

@section('title', 'Procurement History - ConsoliData')

@section('content')
<div class="page-header">
    <div>
        <h1>Procurement History</h1>
        <p>Review completed purchase requests and their final procurement records.</p>
    </div>
    <a href="{{ route('unit.pr.index') }}" class="btn btn-primary">Back to Requests</a>
</div>

<div class="page-card">
    <table>
        <thead>
            <tr>
                <th>PR Ref</th>
                <th>PPMP Ref</th>
                <th>Purpose</th>
                <th>Items</th>
                <th>Total Budget</th>
                <th>Status</th>
                <th>Completed</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchaseRequests as $purchaseRequest)
                <tr>
                    <td>#{{ $purchaseRequest->id }}</td>
                    <td>{{ $purchaseRequest->ppmp_id ? '#'.$purchaseRequest->ppmp_id : '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($purchaseRequest->purpose ?: '-', 80) }}</td>
                    <td>{{ $purchaseRequest->items_count }}</td>
                    <td>{{ number_format((float) $purchaseRequest->total_estimated_budget, 2) }}</td>
                    <td>{{ $purchaseRequest->status }}</td>
                    <td>{{ $purchaseRequest->confirmed_at ? \Illuminate\Support\Carbon::parse($purchaseRequest->confirmed_at)->format('M d, Y h:i A') : \Illuminate\Support\Carbon::parse($purchaseRequest->updated_at)->format('M d, Y h:i A') }}</td>
                    <td>
                        <a href="{{ route('unit.pr.show', $purchaseRequest->id) }}" class="btn btn-primary">View Details</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">No completed procurement history found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
