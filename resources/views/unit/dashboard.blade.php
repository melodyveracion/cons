@extends('unit.layout')

@section('title', 'Unit Dashboard - ConsoliData')

@section('content')
@php
    $user = auth()->user();

    $departmentName = null;
    $fundSourceName = null;

    $hasDepartmentTable = \Illuminate\Support\Facades\Schema::hasTable('department_units');
    $hasFundSourceTable = \Illuminate\Support\Facades\Schema::hasTable('fund_sources');

    if ($hasDepartmentTable && \Illuminate\Support\Facades\Schema::hasColumn('department_units', 'name') && $user->department_unit_id) {
        $departmentName = \Illuminate\Support\Facades\DB::table('department_units')
            ->where('id', $user->department_unit_id)
            ->value('name');
    }

    if ($hasFundSourceTable && \Illuminate\Support\Facades\Schema::hasColumn('fund_sources', 'name') && $user->fund_source_id) {
        $fundSourceName = \Illuminate\Support\Facades\DB::table('fund_sources')
            ->where('id', $user->fund_source_id)
            ->value('name');
    }

    $ppmpReady = \Illuminate\Support\Facades\Schema::hasTable('ppmps')
        && \Illuminate\Support\Facades\Schema::hasColumn('ppmps', 'user_id');
    $prReady = \Illuminate\Support\Facades\Schema::hasTable('purchase_requests')
        && \Illuminate\Support\Facades\Schema::hasColumn('purchase_requests', 'user_id');
    $notificationsReady = \Illuminate\Support\Facades\Schema::hasTable('notifications')
        && \Illuminate\Support\Facades\Schema::hasColumn('notifications', 'user_id');
    $ppmpItemsReady = \Illuminate\Support\Facades\Schema::hasTable('ppmp_items')
        && \Illuminate\Support\Facades\Schema::hasColumn('ppmp_items', 'estimated_budget');
    $prItemsReady = \Illuminate\Support\Facades\Schema::hasTable('purchase_request_items')
        && \Illuminate\Support\Facades\Schema::hasColumn('purchase_request_items', 'estimated_budget');

    $ppmpCount = $ppmpReady
        ? \Illuminate\Support\Facades\DB::table('ppmps')->where('user_id', $user->id)->count()
        : 0;

    $prCount = $prReady
        ? \Illuminate\Support\Facades\DB::table('purchase_requests')->where('user_id', $user->id)->count()
        : 0;

    $pendingPrCount = ($prReady && \Illuminate\Support\Facades\Schema::hasColumn('purchase_requests', 'status'))
        ? \Illuminate\Support\Facades\DB::table('purchase_requests')
            ->where('user_id', $user->id)
            ->where('status', 'Submitted')
            ->count()
        : 0;

    $approvedPrCount = ($prReady && \Illuminate\Support\Facades\Schema::hasColumn('purchase_requests', 'status'))
        ? \Illuminate\Support\Facades\DB::table('purchase_requests')
            ->where('user_id', $user->id)
            ->where('status', 'Approved')
            ->count()
        : 0;

    $unreadNotifications = ($notificationsReady && \Illuminate\Support\Facades\Schema::hasColumn('notifications', 'is_read'))
        ? \Illuminate\Support\Facades\DB::table('notifications')
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->count()
        : 0;

    $totalPpmpBudget = ($ppmpReady && $ppmpItemsReady)
        ? \Illuminate\Support\Facades\DB::table('ppmp_items')
            ->join('ppmps', 'ppmp_items.ppmp_id', '=', 'ppmps.id')
            ->where('ppmps.user_id', $user->id)
            ->where('ppmps.status', 'Approved')
            ->sum('ppmp_items.estimated_budget')
        : 0;

    $confirmedPrBudget = ($prReady && $prItemsReady)
        ? \Illuminate\Support\Facades\DB::table('purchase_request_items')
            ->join('purchase_requests', 'purchase_request_items.purchase_request_id', '=', 'purchase_requests.id')
            ->where('purchase_requests.user_id', $user->id)
            ->whereIn('purchase_requests.status', ['Confirmed', 'Completed'])
            ->sum('purchase_request_items.estimated_budget')
        : 0;

    $remainingPpmpBalance = max(0, (float) $totalPpmpBudget - (float) $confirmedPrBudget);
@endphp

<div class="page-shell dashboard-shell">
    <section class="page-card dashboard-hero">
        <div class="page-header page-header-tight">
            <div>
                <span class="eyebrow">Unit Workspace</span>
                <h1>Unit Dashboard</h1>
                <p class="page-subtitle">
                    View your PPMP balance, request progress, and assigned unit information from one official workspace.
                </p>
            </div>

            <a href="{{ route('password.change') }}" class="btn btn-edit">Change Password</a>
        </div>

        <div class="summary-grid">
            <div class="summary-card">
                <span class="info-label">Full Name</span>
                <div class="info-value">{{ $user->name }}</div>
                <div class="info-subtext">{{ $user->email }}</div>
            </div>

            <div class="summary-card">
                <span class="info-label">Role</span>
                <div class="info-value">{{ strtoupper($user->role ?? 'unit') }}</div>
                <div class="info-subtext">Authenticated account</div>
            </div>

            <div class="summary-card">
                <span class="info-label">Department / Unit</span>
                <div class="info-value">{{ $departmentName ?: 'Not assigned yet' }}</div>
                <div class="info-subtext">ID: {{ $user->department_unit_id ?: 'N/A' }}</div>
            </div>

            <div class="summary-card">
                <span class="info-label">Fund Source</span>
                <div class="info-value">{{ $fundSourceName ?: 'Not assigned yet' }}</div>
                <div class="info-subtext">ID: {{ $user->fund_source_id ?: 'N/A' }}</div>
            </div>
        </div>
    </section>

    <div class="stat-grid dashboard-kpi-grid">
    <div class="stat-card">
        <h3>My PPMP</h3>
        <div class="value">{{ $ppmpCount }}</div>
        <div class="caption">{{ $ppmpReady ? 'Live count from database' : 'PPMP table not ready yet' }}</div>
    </div>

    <div class="stat-card">
        <h3>My Purchase Requests</h3>
        <div class="value">{{ $prCount }}</div>
        <div class="caption">{{ $prReady ? 'Live count from database' : 'PR table not ready yet' }}</div>
    </div>

    <div class="stat-card pending">
        <h3>Pending Requests</h3>
        <div class="value">{{ $pendingPrCount }}</div>
        <div class="caption">Requests waiting for review or action</div>
    </div>

    <div class="stat-card notice">
        <h3>Approved PR</h3>
        <div class="value">{{ $approvedPrCount }}</div>
        <div class="caption">Requests already approved and waiting for your confirmation</div>
    </div>

    <div class="stat-card notice">
        <h3>Remaining PPMP Balance</h3>
        <div class="value value-compact">{{ number_format($remainingPpmpBalance, 2) }}</div>
        <div class="caption">Approved PPMP budget minus confirmed / completed PR budget</div>
    </div>

    <div class="stat-card notice">
        <h3>Unread Notifications</h3>
        <div class="value">{{ $unreadNotifications }}</div>
        <div class="caption">{{ $notificationsReady ? 'Notifications assigned to your account' : 'Notification table not ready yet' }}</div>
    </div>
    </div>

    <section class="page-card">
        <div class="section-heading">
            <div>
                <h2>Unit Shortcuts</h2>
                <p>
                    Follow the unit workflow from planning to request monitoring using the most-used screens below.
                </p>
            </div>
        </div>

        <div class="quick-links">
            <a href="{{ route('unit.ppmp.index') }}" class="quick-link">
                <span class="quick-link-title">Manage PPMP</span>
                <span class="quick-link-text">Create, maintain, and submit your PPMP records for administrative review.</span>
            </a>

            <a href="{{ route('unit.pr.index') }}" class="quick-link">
                <span class="quick-link-title">Manage Requests</span>
                <span class="quick-link-text">Prepare and monitor purchase requests derived from your approved PPMP items.</span>
            </a>

            <a href="{{ route('unit.ppmp.remaining') }}" class="quick-link">
                <span class="quick-link-title">Remaining PPMP</span>
                <span class="quick-link-text">Check which approved PPMP items still remain available for request preparation.</span>
            </a>

            <a href="{{ route('unit.procurement-history') }}" class="quick-link">
                <span class="quick-link-title">Procurement History</span>
                <span class="quick-link-text">Review historical request movement, notices, and completed procurement activity.</span>
            </a>

            <a href="{{ route('unit.notifications') }}" class="quick-link">
                <span class="quick-link-title">Notifications</span>
                <span class="quick-link-text">Read approval updates, remarks, and BAC-related notices assigned to your account.</span>
            </a>
        </div>

        <div class="action-row">
            <form method="POST" action="/logout" class="logout-form" data-confirm="Are you sure you want to log out?">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </section>
</div>
@endsection
