
@extends('layouts.app')

@section('title', 'Dashboard | Jajanyuk')
@section('page', 'dashboard')

@section('content')

<div class="container-fluid p-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Last 30 days · updated 5 minutes ago</p>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newItemModal">
                <i class="bi bi-plus-lg me-2"></i>New Item
            </button>

            <button class="btn btn-outline-secondary" type="button" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise"></i>
            </button>

            <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-download"></i>
            </button>

            <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-gear"></i>
            </button>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-sm-6 col-xl-3">
            <div class="card stats-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Customers</p>
                        <h3 class="h5 mb-0">Not tracked</h3>
                        <small class="text-muted">Customer roles are not stored yet</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stats-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stats-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Revenue</p>
                        <h3 class="h5 mb-0">Not available</h3>
                        <small class="text-muted">Sales records are not configured</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stats-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Tenants</p>
                        <h3 class="mb-0">{{ $tenantCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stats-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stats-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Cashiers</p>
                        <h3 class="h5 mb-0">Not tracked</h3>
                        <small class="text-muted">Cashier roles are not stored yet</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- REVENUE AND ACTIVITY --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Tenant Revenue</h5>

                </div>
                <div class="card-body d-flex align-items-center" style="min-height: 320px;">
                    <div class="d-flex align-items-start gap-3 text-muted">
                        <i class="bi bi-bar-chart-line fs-3" aria-hidden="true"></i>
                        <div><p class="fw-semibold mb-1">Revenue data is not available yet</p><p class="small mb-0">Sales records are not configured for tenant reporting.</p></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Owner Tenant</h5>
                </div>

                <div class="card-body">
                    <div class="activity-feed">
                        @php
                            $activities = [
                                ['person-plus', 'New user registered', 'Priya Raman · Engineering · 2 minutes ago'],
                                ['bag-check', 'Order #1234 completed', 'Shipped to Rotterdam · 5 minutes ago'],
                                ['box-arrow-in-right', 'Sign-in from a new device', 'Jane Smith · Chrome · 12 minutes ago'],
                                ['file-earmark-text', 'Monthly revenue report exported', 'CSV · 4,812 rows · 24 minutes ago'],
                                ['currency-dollar', 'Payment received', 'Invoice INV-2098 · 40 minutes ago'],
                                ['exclamation-triangle', 'Server maintenance scheduled', 'Sunday · 1 hour ago'],
                            ];
                        @endphp

                        @foreach ($activities as $activity)
                            <div class="activity-item d-flex gap-3 mb-3">
                                <div class="activity-icon">
                                    <i class="bi bi-{{ $activity[0] }}"></i>
                                </div>
                                <div class="activity-content">
                                    <p class="mb-1 fw-semibold">{{ $activity[1] }}</p>
                                    <small class="text-muted">{{ $activity[2] }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ADDITIONAL CHARTS --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">User Growth (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <div id="userGrowthChart" style="min-height:280px;"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Orders by Category</h5>
                </div>
                <div class="card-body">
                    <div id="orderStatusChart" style="min-height:280px;"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- ORDERS AND STORAGE --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Orders</h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="recent-orders-table">
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No order data available
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Storage Status</h5>
                </div>
                <div class="card-body">
                    <div id="storageStatusChart"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- SALES LOCATION --}}
    {{-- <div class="row g-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Sales by Location</h5>
                </div>
                <div class="card-body">
                    <div id="salesByLocationChart" style="min-height:400px;width:100%;"></div>
                </div>
            </div>
        </div>
    </div> --}}

</div>

{{-- ICON DEMO MODAL --}}
<div class="modal fade" id="iconDemoModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Icon System Demo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    @foreach ([
                        ['speedometer2', 'Dashboard'],
                        ['people', 'Users'],
                        ['graph-up', 'Analytics'],
                        ['gear', 'Settings'],
                    ] as $icon)
                        <div class="col-md-3 text-center">
                            <div class="p-3 border rounded">
                                <i class="bi bi-{{ $icon[0] }} fs-2"></i>
                                <p class="mb-0">{{ $icon[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- QUICK ADD MODAL --}}
<div class="modal fade" id="newItemModal" tabindex="-1"
     aria-labelledby="newItemModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" x-data="quickAddForm()">

            <div class="modal-header">
                <h5 class="modal-title" id="newItemModalLabel">
                    <i class="bi bi-plus-circle text-primary me-2"></i>
                    Quick Add
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p class="text-muted small mb-4">
                    Create a new item quickly from the dashboard.
                </p>

                <div class="mb-4">
                    <label class="form-label fw-semibold">What would you like to add?</label>

                    <div class="btn-group w-100">
                        <button type="button" class="btn btn-outline-primary"
                                :class="{active: itemType === 'task'}"
                                @click="itemType = 'task'">Task</button>

                        <button type="button" class="btn btn-outline-success"
                                :class="{active: itemType === 'note'}"
                                @click="itemType = 'note'">Note</button>

                        <button type="button" class="btn btn-outline-info"
                                :class="{active: itemType === 'event'}"
                                @click="itemType = 'event'">Event</button>

                        <button type="button" class="btn btn-outline-warning"
                                :class="{active: itemType === 'reminder'}"
                                @click="itemType = 'reminder'">Reminder</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="itemTitle" class="form-label">Title</label>
                    <input type="text" class="form-control"
                           id="itemTitle" x-model="title"
                           placeholder="Enter a title...">
                </div>

                <div class="mb-3">
                    <label for="itemDescription" class="form-label">Description</label>
                    <textarea class="form-control" id="itemDescription"
                              rows="3" x-model="description"
                              placeholder="Add some details..."></textarea>
                </div>

                <div class="mb-3" x-show="itemType === 'task'">
                    <label class="form-label">Priority</label>
                    <select class="form-select" x-model="priority">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

                <div class="mb-3" x-show="itemType === 'event' || itemType === 'reminder'">
                    <label for="itemDate" class="form-label">Date & Time</label>
                    <input type="datetime-local" class="form-control"
                           id="itemDate" x-model="dateTime">
                </div>

                <div class="mb-3" x-show="itemType === 'task'">
                    <label for="assignTo" class="form-label">Assign to</label>
                    <select class="form-select" id="assignTo" x-model="assignee">
                        <option value="">Select team member...</option>
                        <option value="john">John Doe</option>
                        <option value="jane">Jane Smith</option>
                        <option value="mike">Mike Johnson</option>
                        <option value="sarah">Sarah Williams</option>
                    </select>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">Cancel</button>

                <button type="button" class="btn btn-primary"
                        @click="saveItem()"
                        data-bs-dismiss="modal">
                    <i class="bi bi-check-lg me-1"></i>
                    Create Item
                </button>
            </div>

        </div>
    </div>
</div>

@endsection
