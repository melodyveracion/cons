@extends('admin.layout')

@section('content')
<div class="page-shell">
    <div>
        <h1 class="page-title">Validate PPMP</h1>
        <p class="page-subtitle">
            Review submitted procurement plans, inspect the full PPMP details, and return plans to the unit with remarks when corrections are needed.
        </p>
    </div>

    <div class="stats-grid">
        <div class="metric-card">
            <div class="metric-label">Total PPMP</div>
            <div class="metric-value">{{ $summary['total'] }}</div>
            <div class="metric-caption">All PPMP records currently in the system.</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Submitted</div>
            <div class="metric-value">{{ $summary['submitted'] }}</div>
            <div class="metric-caption">Ready for admin review and action.</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Approved</div>
            <div class="metric-value">{{ $summary['approved'] }}</div>
            <div class="metric-caption">Already accepted and usable for PR creation.</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Draft / Returned</div>
            <div class="metric-value">{{ $summary['draft'] }}</div>
            <div class="metric-caption">Waiting for the unit to complete or revise details.</div>
        </div>
    </div>

    <div class="panel-card">
        <h2 style="margin-top:0;">Filters</h2>
        <form method="GET" action="{{ route('admin.ppmp.validate') }}" class="filter-grid">
            <div>
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All Statuses</option>
                    @foreach(['Draft', 'Submitted', 'Approved'] as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="department_unit_id">Department / Unit</label>
                <select id="department_unit_id" name="department_unit_id">
                    <option value="">All Units</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ (string) request('department_unit_id') === (string) $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="inline-actions">
                <button type="submit" class="btn-primary">Apply Filter</button>
                <a href="{{ route('admin.ppmp.validate') }}" class="btn-edit">Reset</a>
            </div>
        </form>
    </div>

    <div class="panel-card">
        <div class="inline-actions" style="justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h2 style="margin:0;">PPMP Review Queue</h2>
            <span class="muted-text">{{ $ppmps->count() }} record(s)</span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>PPMP</th>
                        <th>Owner</th>
                        <th>Assignment</th>
                        <th>Items / Budget</th>
                        <th>Status</th>
                        <th>Review Remarks</th>
                        <th width="320">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ppmps as $ppmp)
                        @php
                            $statusClass = match ($ppmp->status) {
                                'Approved' => 'status-badge status-approved',
                                'Submitted' => 'status-badge status-submitted',
                                default => 'status-badge status-draft',
                            };
                        @endphp
                        <tr>
                            <td class="stacked-meta">
                                <strong>#{{ $ppmp->id }}</strong><br>
                                <small>Fiscal Year: {{ $ppmp->fiscal_year ?: '-' }}</small><br>
                                <small>Created: {{ \Illuminate\Support\Carbon::parse($ppmp->created_at)->format('M d, Y h:i A') }}</small>
                            </td>
                            <td class="stacked-meta">
                                <strong>{{ $ppmp->user_name ?? 'Unknown User' }}</strong><br>
                                <small>{{ $ppmp->user_email ?? 'No email' }}</small>
                            </td>
                            <td class="stacked-meta">
                                <strong>{{ $ppmp->department_name ?? 'Unassigned' }}</strong><br>
                                <small>{{ $ppmp->fund_source_name ?? 'Unassigned' }}</small>
                            </td>
                            <td class="stacked-meta">
                                <strong>{{ $ppmp->items_count }} item(s)</strong><br>
                                <small>Total Budget: {{ number_format((float) $ppmp->total_estimated_budget, 2) }}</small>
                            </td>
                            <td>
                                <span class="{{ $statusClass }}">{{ $ppmp->status }}</span>
                            </td>
                            <td>{{ $ppmp->review_remarks ?: 'No remarks yet.' }}</td>
                            <td>
                                <div class="action-stack">
                                    <a href="{{ route('admin.ppmp.show', $ppmp->id) }}" class="btn-edit">View Details</a>

                                    @if($ppmp->status === 'Submitted')
                                        <form action="{{ route('admin.ppmp.approve', $ppmp->id) }}" method="POST" data-confirm="Approve this PPMP?">
                                            @csrf
                                            <button type="submit" class="btn-primary">Approve PPMP</button>
                                        </form>

                                        <form action="{{ route('admin.ppmp.disapprove', $ppmp->id) }}" method="POST" data-confirm="Return this PPMP to draft?">
                                            @csrf
                                            <textarea name="reason" rows="2" placeholder="State the corrections the unit must fix" required></textarea>
                                            <button type="submit" class="btn-danger">Return to Draft</button>
                                        </form>
                                    @elseif($ppmp->status === 'Approved')
                                        <span class="muted-text">This PPMP is already approved.</span>
                                    @else
                                        <span class="muted-text">Waiting for the unit to submit a complete PPMP.</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">No PPMP records matched the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
