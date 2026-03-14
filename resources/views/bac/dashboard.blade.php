@extends('bac.layout')

@section('title', 'BAC Dashboard - ConsoliData')

@section('content')
@php
    $totalRequests = \App\Models\PurchaseRequest::count();
    $pendingRequests = \App\Models\PurchaseRequest::whereIn('status', ['Pending', 'Submitted', 'Under Review'])->count();
    $completedRequests = \App\Models\PurchaseRequest::where('status', 'Completed')->count();
    $consolidatedItems = \App\Models\ConsolidatedItem::count();
    $awardedBids = \App\Models\Bidding::where('status', 'Won')->count();
    $deliveries = \App\Models\Delivery::count();
    $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
@endphp

<div class="page-shell dashboard-shell">
    <section class="page-card dashboard-hero">
        <span class="eyebrow">BAC Operations</span>
        <h1>BAC Dashboard</h1>
        <p class="page-subtitle">
            Review purchase requests, manage procurement processing, and monitor delivery and inventory movement from one operational workspace.
        </p>
    </section>

    <div class="stat-grid dashboard-kpi-grid">
        <div class="stat-card">
            <h3>Total Requests</h3>
            <div class="value">{{ $totalRequests }}</div>
            <div class="caption">All purchase requests in the system</div>
        </div>
        <div class="stat-card pending">
            <h3>Pending Review</h3>
            <div class="value">{{ $pendingRequests }}</div>
            <div class="caption">Requests waiting for further BAC action</div>
        </div>
        <div class="stat-card approved">
            <h3>Completed</h3>
            <div class="value">{{ $completedRequests }}</div>
            <div class="caption">Requests with completed processing</div>
        </div>
        <div class="stat-card notice">
            <h3>Consolidated Items</h3>
            <div class="value">{{ $consolidatedItems }}</div>
            <div class="caption">Grouped lines ready for bidding</div>
        </div>
        <div class="stat-card notice">
            <h3>Awarded Bids</h3>
            <div class="value">{{ $awardedBids }}</div>
            <div class="caption">Winning supplier selections recorded</div>
        </div>
        <div class="stat-card">
            <h3>Deliveries</h3>
            <div class="value">{{ $deliveries }}</div>
            <div class="caption">Delivery and receiving records saved</div>
        </div>
        <div class="stat-card notice">
            <h3>Unread Notifications</h3>
            <div class="value">{{ $unreadNotifications }}</div>
            <div class="caption">Notifications currently assigned to your BAC account</div>
        </div>
    </div>

    <section class="page-card">
        <div class="section-heading">
            <div>
                <h2>BAC Shortcuts</h2>
                <p>
                    Open the most-used processing screens for request review, procurement handling, and account monitoring.
                </p>
            </div>
        </div>

        <div class="quick-links">
            <a href="{{ route('bac.pr.index') }}" class="quick-link">
                <span class="quick-link-title">Purchase Requests</span>
                <span class="quick-link-text">Review request details and upload BAC notices after unit confirmation.</span>
            </a>

            <a href="{{ route('bac.consolidation.index') }}" class="quick-link">
                <span class="quick-link-title">Consolidation</span>
                <span class="quick-link-text">Group confirmed request items into consolidated procurement lines for processing.</span>
            </a>

            <a href="{{ route('bac.biddings.index') }}" class="quick-link">
                <span class="quick-link-title">Biddings</span>
                <span class="quick-link-text">Record supplier bids and document awarded supplier selections.</span>
            </a>

            <a href="{{ route('bac.deliveries.index') }}" class="quick-link">
                <span class="quick-link-title">Deliveries</span>
                <span class="quick-link-text">Register delivery records and move awarded items into received status.</span>
            </a>

            <a href="{{ route('bac.inventory.index') }}" class="quick-link">
                <span class="quick-link-title">Inventory</span>
                <span class="quick-link-text">Track received inventory entries generated from recorded deliveries.</span>
            </a>

            <a href="{{ route('bac.notifications') }}" class="quick-link">
                <span class="quick-link-title">Notifications</span>
                <span class="quick-link-text">Read updates related to requests, notices, and procurement movement.</span>
            </a>

            <a href="{{ route('bac.profile') }}" class="quick-link">
                <span class="quick-link-title">My Account</span>
                <span class="quick-link-text">View your BAC account details and maintain your personal access settings.</span>
            </a>
        </div>
    </section>
</div>
@endsection
