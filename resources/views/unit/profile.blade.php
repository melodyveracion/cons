@extends('unit.layout')

@section('title', 'My Account - ConsoliData')

@section('content')
<div class="page-header">
    <div>
        <h1>My Account</h1>
        <p>Review your account information and update your password when needed.</p>
    </div>
    <a href="{{ route('password.change') }}" class="btn btn-primary">Change Password</a>
</div>

<div class="page-card">
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Full Name</span>
            <div class="info-value">{{ auth()->user()->name }}</div>
        </div>
        <div class="info-item">
            <span class="info-label">Email Address</span>
            <div class="info-value">{{ auth()->user()->email }}</div>
        </div>
        <div class="info-item">
            <span class="info-label">Department / Unit</span>
            <div class="info-value">{{ $departmentName ?: 'Not assigned yet' }}</div>
        </div>
        <div class="info-item">
            <span class="info-label">Fund Source</span>
            <div class="info-value">{{ $fundSourceName ?: 'Not assigned yet' }}</div>
        </div>
    </div>
</div>
@endsection
