@extends('unit.layout')

@section('title', 'Manage PPMP - ConsoliData')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1>Manage PPMP</h1>
            <p>Manage draft PPMPs, submit them for review, and create purchase requests from approved plans.</p>
        </div>
    </div>

    <div class="panel-card">
        <div class="inline-actions" style="justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h2 style="margin:0;">PPMP Records</h2>
            <span class="muted-text">{{ $ppmps->count() }} record(s)</span>
        </div>

        <div class="action-row" style="margin-top:0;">
            <a href="{{ route('unit.ppmp.create') }}" class="btn btn-primary">Create PPMP</a>
            <a href="{{ route('unit.ppmp.uploadForm') }}" class="btn btn-edit">Upload PPMP CSV</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fiscal Year</th>
                        <th>Department / Unit</th>
                        <th>Fund Source</th>
                        <th>Items</th>
                        <th>Total Budget</th>
                        <th>Status</th>
                        <th>Review Remarks</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ppmps as $ppmp)
                        @php
                            $statusClass = match ($ppmp->status) {
                                'Submitted' => 'status-badge status-submitted',
                                'Approved' => 'status-badge status-approved',
                                default => 'status-badge status-draft',
                            };
                        @endphp
                        <tr>
                            <td>#{{ $ppmp->id }}</td>
                            <td>{{ $ppmp->fiscal_year ?: '-' }}</td>
                            <td>{{ $ppmp->department_name ?? 'Unassigned' }}</td>
                            <td>{{ $ppmp->fund_source_name ?? 'Unassigned' }}</td>
                            <td>{{ $ppmp->items_count }}</td>
                            <td>{{ number_format((float) $ppmp->total_estimated_budget, 2) }}</td>
                            <td><span class="{{ $statusClass }}">{{ $ppmp->status }}</span></td>
                            <td>{{ $ppmp->review_remarks ?: '-' }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($ppmp->created_at)->format('M d, Y h:i A') }}</td>
                            <td>
                                <div class="inline-actions">
                                    <a href="{{ route('unit.ppmp.edit', $ppmp->id) }}" class="btn btn-primary">View / Edit</a>
                                    @if($ppmp->status === 'Approved')
                                        <a href="{{ route('unit.pr.create', ['ppmp_id' => $ppmp->id]) }}" class="btn btn-edit">Create PR</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align:center;">No PPMP records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
