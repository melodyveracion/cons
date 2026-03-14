@extends('unit.layout')

@section('title', 'Remaining PPMP Items - ConsoliData')

@section('content')
<div class="page-header">
    <div>
        <h1>Remaining PPMP Items</h1>
        <p>Remaining balance is based on confirmed purchase requests only: original PPMP quantity minus confirmed/completed PR quantity.</p>
    </div>
</div>

<div class="page-card">
    <form method="GET" action="{{ route('unit.ppmp.remaining') }}" style="margin-bottom:18px;">
        <label for="ppmp_id">Filter by Approved PPMP</label>
        <div class="action-row" style="margin-top:0;">
            <select id="ppmp_id" name="ppmp_id">
                <option value="">All Approved PPMP</option>
                @foreach($approvedPpmps as $ppmp)
                    <option value="{{ $ppmp->id }}" {{ (string) $selectedPpmpId === (string) $ppmp->id ? 'selected' : '' }}>
                        PPMP #{{ $ppmp->id }} | FY {{ $ppmp->fiscal_year ?: '-' }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Apply Filter</button>
            <a href="{{ route('unit.ppmp.remaining') }}" class="btn btn-primary">Reset</a>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>PPMP Ref</th>
                <th>Fiscal Year</th>
                <th>Category</th>
                <th>Item Name</th>
                <th>Total Qty</th>
                <th>Used Qty</th>
                <th>Remaining Qty</th>
                <th>Unit</th>
                <th>Total Budget</th>
                <th>Used Budget</th>
                <th>Remaining Budget</th>
                <th>PPMP Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>#{{ $item->ppmp_reference }}</td>
                    <td>{{ $item->fiscal_year ?: '-' }}</td>
                    <td>{{ $item->category_name ?: '-' }}</td>
                    <td>{{ $item->item_name ?: $item->description }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->used_quantity }}</td>
                    <td>{{ $item->remaining_quantity }}</td>
                    <td>{{ $item->unit ?: '-' }}</td>
                    <td>{{ number_format($item->estimated_budget, 2) }}</td>
                    <td>{{ number_format($item->used_budget, 2) }}</td>
                    <td>{{ number_format($item->remaining_budget, 2) }}</td>
                    <td>{{ $item->ppmp_status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="text-align:center;">No approved PPMP items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
