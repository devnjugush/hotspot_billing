@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-color: #1c78c0;
        --secondary-color: #0d3a5f;
        --success-color: #12b533;
        --warning-color: #ffc107;
        --info-color: #17a2b8;
        --dark-color: #343a40;
        --light-bg: #f8f9fa;
        --card-bg: #ffffff;
        --font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background-color: var(--light-bg);
        font-family: var(--font-family);
    }

    .dashboard-container {
        padding: 30px 15px;
    }

    /* Welcome banner */
    .welcome-banner {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: #fff;
        padding: 20px 25px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .welcome-banner h4 {
        margin: 0;
        font-weight: 600;
    }

    /* Quick actions */
    .quick-actions {
        margin-bottom: 25px;
    }

    .quick-actions .btn {
        border-radius: 30px;
        font-size: 14px;
        margin-right: 10px;
    }

    /* Stats Cards */
    .dashboard-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .dashboard-card .card-body {
        padding: 25px;
    }

    .dashboard-card h5 {
        font-weight: 500;
        font-size: 15px;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 5px;
    }

    .dashboard-card h3 {
        font-weight: 700;
        font-size: 26px;
        color: #fff;
        margin-bottom: 0;
    }

    .dashboard-card i {
        font-size: 32px;
        opacity: 0.3;
        position: absolute;
        top: 15px;
        right: 15px;
    }

    .bg-success { background-color: var(--success-color) !important; }
    .bg-primary { background-color: var(--primary-color) !important; }
    .bg-warning { background-color: var(--warning-color) !important; }
    .bg-info { background-color: var(--info-color) !important; }

    /* Table Styling */
    .payments-table-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .payments-table-card .card-header {
        background-color: var(--secondary-color);
        color: #fff;
        border-bottom: none;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        font-weight: 600;
        font-size: 18px;
    }

    .table thead th {
        background-color: var(--secondary-color);
        color: #fff;
        border: none;
        padding: 12px 16px;
        font-weight: 600;
    }

    .table tbody tr:hover {
        background-color: #f1f1f1;
    }

    .table td {
        padding: 12px 16px;
        vertical-align: middle;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    .badge.bg-success { background-color: #12b533; }
    .badge.bg-warning { background-color: #ffc107; }
    .badge.bg-danger { background-color: #dc3545; }

    /* Activity feed */
    .activity-feed {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin-top: 25px;
    }

    .activity-feed h5 {
        font-weight: 600;
        margin-bottom: 15px;
    }

    .activity-item {
        font-size: 14px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }

    .activity-item i {
        color: var(--primary-color);
        margin-right: 8px;
    }
</style>

<div class="container dashboard-container">
    
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h4>👋 Welcome back, {{ Auth::user()->name ?? 'Admin' }}!</h4>
        <span>{{ now()->format('l, d M Y') }}</span>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions mb-4">
        <a href="{{ url('/packages/create') }}" class="btn btn-outline-primary">➕ Add Package</a>
        <a href="{{ url('/users') }}" class="btn btn-outline-secondary">👥 View Users</a>
        <a href="{{ url('/reports') }}" class="btn btn-outline-success">📊 Generate Report</a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-6">
            <div class="card dashboard-card text-white bg-success">
                <div class="card-body">
                    <h5>Total Revenue</h5>
                    <h3>KES {{ number_format($totalRevenue, 2) }}</h3>
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card dashboard-card text-white bg-primary">
                <div class="card-body">
                    <h5>Successful Payments</h5>
                    <h3>{{ $successfulPayments }}</h3>
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card dashboard-card text-white bg-warning">
                <div class="card-body">
                    <h5>Pending Payments</h5>
                    <h3>{{ $pendingPayments }}</h3>
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card dashboard-card text-white bg-info">
                <div class="card-body">
                    <h5>Most Popular Package</h5>
                    <h3>{{ $popularPackage ? $popularPackage->name : 'N/A' }}</h3>
                    <i class="fas fa-box"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card payments-table-card">
        <div class="card-header">
            <h5 class="mb-0">Payments List</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Package</th>
                            <th>Amount (KES)</th>
                            <th>Status</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>{{ $payment->package->name }}</td>
                                <td>{{ number_format($payment->amount, 2) }}</td>
                                <td>
                                    @if($payment->status == 'success')
                                        <span class="badge bg-success">Success</span>
                                    @elseif($payment->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucfirst($payment->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $payment->transaction_id ?? 'N/A' }}</td>
                                <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No payments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center p-3">
                {{ $payments->links('pagination::simple-bootstrap-4') }}
            </div>
        </div>
    </div>

    <!-- Activity Feed -->
    <div class="activity-feed">
        <h5>Recent Activity</h5>
        <div class="activity-item"><i class="fas fa-check-circle"></i> Payment #123 marked as successful</div>
        <div class="activity-item"><i class="fas fa-user-plus"></i> New user registered: John Doe</div>
        <div class="activity-item"><i class="fas fa-box"></i> Package "1 Hour" purchased</div>
        <div class="activity-item"><i class="fas fa-sync"></i> Payment #120 status updated to pending</div>
    </div>
</div>

<!-- FontAwesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
