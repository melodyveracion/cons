@extends('unit.layout')

@section('title', 'Purchase Requests - ConsoliData')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1>Purchase Requests</h1>
            <p>Create, review, submit, and confirm your purchase requests.</p>
        </div>
        <a href="{{ route('unit.pr.create') }}" class="btn btn-primary">Create Request</a>
    </div>

    <div class="panel-card">
        <div class="inline-actions" style="justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h2 style="margin:0;">Request List</h2>
            <span class="muted-text">{{ $purchaseRequests->count() }} record(s)</span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PPMP Ref</th>
                        <th>Purpose</th>
                        <th>Department / Unit</th>
                        <th>Fund Source</th>
                        <th>Items</th>
                        <th>Total Budget</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseRequests as $purchaseRequest)
                        @php
                            $statusClass = match ($purchaseRequest->status) {
                                'Submitted' => 'status-badge status-submitted',
                                'Approved' => 'status-badge status-approved',
                                'Confirmed' => 'status-badge status-confirmed',
                                'Completed' => 'status-badge status-completed',
                                'Disapproved' => 'status-badge status-disapproved',
                                default => 'status-badge status-draft',
                            };
                        @endphp
                        <tr>
                            <td>#{{ $purchaseRequest->id }}</td>
                            <td>{{ $purchaseRequest->ppmp_id ? '#'.$purchaseRequest->ppmp_id : '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($purchaseRequest->purpose ?: '-', 60) }}</td>
                            <td>{{ $purchaseRequest->department_name ?? 'Unassigned' }}</td>
                            <td>{{ $purchaseRequest->fund_source_name ?? 'Unassigned' }}</td>
                            <td>{{ $purchaseRequest->items_count }}</td>
                            <td>{{ number_format((float) $purchaseRequest->total_estimated_budget, 2) }}</td>
                            <td class="stacked-meta">
                                <span class="{{ $statusClass }}">{{ $purchaseRequest->status }}</span>
                                @if($purchaseRequest->status === 'Approved')
                                    <br><small>Waiting for your confirmation before BAC can proceed</small>
                                @elseif($purchaseRequest->status === 'Confirmed')
                                    <br><small>Forwarded to BAC for notice handling</small>
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Carbon::parse($purchaseRequest->created_at)->format('M d, Y h:i A') }}</td>
                            <td>
                                <div class="inline-actions">
                                    <a href="{{ route('unit.pr.show', $purchaseRequest->id) }}" class="btn btn-primary">View</a>
                                    <a href="{{ route('unit.pr.print', $purchaseRequest->id) }}" target="_blank" rel="noopener" class="btn btn-edit">Print</a>
                                    @if(in_array($purchaseRequest->status, ['Draft', 'Disapproved'], true))
                                        <a href="{{ route('unit.pr.edit', $purchaseRequest->id) }}" class="btn btn-edit">Edit</a>
                                    @endif
                                    @if($purchaseRequest->status === 'Approved')
                                        <form action="{{ route('unit.pr.confirm', $purchaseRequest->id) }}" method="POST" data-confirm="Confirm this approved request and forward it to BAC?">
                                            @csrf
                                            <button type="submit" class="btn-create">Confirm</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align:center;">No purchase requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
