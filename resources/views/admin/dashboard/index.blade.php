@extends('layouts.app')

@section('title', 'Admin Dashboard - VMS')

@section('page-title', 'Admin Dashboard')
@section('page-description', 'System overview and administration')

@section('content')
<div class="row">
    <!-- System Stats -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number">{{ $totalUsers }}</h2>
                <p class="stat-label text-light">Total Users</p>
                <div class="mt-2">
                    <small>Active: {{ $activeUsers }} | Inactive: {{ $inactiveUsers }}</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h2 class="stat-number">{{ $todayVisitors }}</h2>
                <p class="stat-label text-light">Today's Visitors</p>
                <div class="mt-2">
                    <small>Checked In: {{ $checkedInVisitors }}</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h2 class="stat-number">{{ $waitingVisitors }}</h2>
                <p class="stat-label text-light">Currently Waiting</p>
                <div class="mt-2">
                    <small>Long wait: {{ $longWaitVisitors }}</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h2 class="stat-number">{{ $totalVisitors }}</h2>
                <p class="stat-label text-light">All Time Visitors</p>
                <div class="mt-2">
                    <small>This month: {{ $monthVisitors }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Actions -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i> Add New User
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-cogs me-2"></i> System Settings
                    </a>
                    <a href="{{ route('admin.visitors.index') }}" class="btn btn-outline-success">
                        <i class="fas fa-list me-2"></i> View All Visitors
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-info">
                        <i class="fas fa-chart-bar me-2"></i> Generate Reports
                    </a>
                    <a href="{{ route('admin.logs.index') }}" class="btn btn-outline-warning">
                        <i class="fas fa-history me-2"></i> View Activity Logs
                    </a>
                </div>
            </div>
        </div>
        
        <!-- System Status -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">System Status</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Database</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Storage</span>
                        <span class="badge bg-success">{{ $storageUsage }}% Free</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Last Backup</span>
                        <span>{{ $lastBackup ? $lastBackup->diffForHumans() : 'Never' }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>System Version</span>
                        <span>v1.0.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Visitors -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Visitors</h5>
                <a href="{{ route('admin.visitors.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentVisitors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Visitor</th>
                                <th>To See</th>
                                <th>Check-in Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentVisitors as $visitor)
                            <tr>
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->company }}</small>
                                </td>
                                <td>{{ $visitor->officeHolder->name ?? 'N/A' }}</td>
                                <td>
                                    {{ $visitor->check_in_time ? $visitor->check_in_time->format('h:i A') : 'N/A' }}
                                    <br>
                                    <small class="text-muted">{{ $visitor->check_in_time ? $visitor->check_in_time->format('M d') : '' }}</small>
                                </td>
                                <td>
                                    {!! $visitor->status_badge !!}
                                    @if($visitor->isWaiting() && $visitor->waiting_time_minutes > 30)
                                        <br><small class="text-danger">Waiting: {{ $visitor->waiting_time }}</small>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.visitors.show', $visitor->id) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No recent visitors found.</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- User Distribution -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">User Distribution by Role</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div id="userRoleChart" style="height: 200px;"></div>
                    </div>
                    <div class="col-md-4">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between">
                                <span>Administrators</span>
                                <span class="badge bg-primary">{{ $adminCount }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between">
                                <span>Receptionists</span>
                                <span class="badge bg-success">{{ $receptionistCount }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between">
                                <span>Office Holders</span>
                                <span class="badge bg-warning">{{ $officeHolderCount }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent System Activity -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent System Activity</h5>
                <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-outline-warning">View All Logs</a>
            </div>
            <div class="card-body">
                @if($recentActivity->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActivity as $activity)
                            <tr>
                                <td>{{ $activity->created_at->diffForHumans() }}</td>
                                <td>{{ $activity->causer->name ?? 'System' }}</td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($activity->description) }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        @if($activity->properties)
                                            {{ json_encode($activity->properties) }}
                                        @endif
                                    </small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No recent activity found.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Chart.js for charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function() {
        // User Role Distribution Chart
        const userRoleCtx = document.getElementById('userRoleChart').getContext('2d');
        const userRoleChart = new Chart(userRoleCtx, {
            type: 'doughnut',
            data: {
                labels: ['Administrators', 'Receptionists', 'Office Holders'],
                datasets: [{
                    data: [{{ $adminCount }}, {{ $receptionistCount }}, {{ $officeHolderCount }}],
                    backgroundColor: [
                        '#2c3e50',
                        '#27ae60',
                        '#f39c12'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Auto-refresh dashboard every 60 seconds
        setInterval(function() {
            updateDashboardStats();
        }, 60000);
        
        function updateDashboardStats() {
            $.ajax({
                url: '{{ route("admin.dashboard.stats") }}',
                method: 'GET',
                success: function(data) {
                    // Update visitor counts
                    $('#todayVisitorsCount').text(data.today_visitors);
                    $('#waitingVisitorsCount').text(data.waiting_visitors);
                    
                    // Show notification if waiting visitors increased
                    if (data.waiting_visitors > {{ $waitingVisitors }}) {
                        showNotification('New visitors waiting', 'There are new visitors waiting to be attended.');
                    }
                }
            });
        }
        
        function showNotification(title, message) {
            // Check if browser supports notifications
            if (!("Notification" in window)) {
                return;
            }
            
            // Check if permission is granted
            if (Notification.permission === "granted") {
                new Notification(title, { body: message });
            } else if (Notification.permission !== "denied") {
                Notification.requestPermission().then(permission => {
                    if (permission === "granted") {
                        new Notification(title, { body: message });
                    }
                });
            }
        }
    });
</script>

<style>
    .stat-card {
        border-radius: 10px;
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.8;
        margin-bottom: 10px;
    }
    
    .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.9;
    }
</style>
@endsection