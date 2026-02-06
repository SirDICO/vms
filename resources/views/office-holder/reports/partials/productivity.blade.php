<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Productivity Analysis - Custom Report</h5>
        <small class="text-muted">
            Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
            @if(isset($groupBy) && $groupBy)
                | Grouped by: {{ ucfirst($groupBy) }}
            @endif
        </small>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $totalMeetings }}</h3>
                        <small>Total Meetings</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $avgDuration ? round($avgDuration) : 0 }} min</h3>
                        <small>Average Duration</small>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($groupBy) && $groupBy && isset($data) && $data->count() > 0)
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>{{ ucfirst($groupBy) }}</th>
                        <th>Meeting Count</th>
                        <th>Avg Duration (min)</th>
                        <th>Trend</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    @php
                        $count = $item->count ?? ($item['count'] ?? 0);
                        $avgDurationItem = $item->avg_duration ?? ($item['avg_duration'] ?? 0);
                        $groupValue = $item->{$groupBy} ?? ($item[$groupBy] ?? 'N/A');
                        $percentage = $totalMeetings > 0 ? ($count / $totalMeetings) * 100 : 0;
                    @endphp
                    <tr>
                        <td>{{ $groupValue }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-success">{{ round($avgDurationItem) }} min</span>
                        </td>
                        <td>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     style="width: {{ $percentage }}%">
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @elseif(isset($data) && $data->count() > 0)
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Meeting Date</th>
                        <th>Duration (min)</th>
                        <th>Wait Time (min)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $visitor)
                    <tr>
                        <td>{{ $visitor->full_name }}</td>
                        <td>{{ $visitor->created_at->format('M d, Y') }}</td>
                        <td>
                            <span class="badge bg-info">{{ $visitor->duration_minutes ?? 'N/A' }} min</span>
                        </td>
                        <td>
                            <span class="badge {{ ($visitor->waiting_time_minutes ?? 0) > 30 ? 'bg-danger' : 'bg-warning' }}">
                                {{ $visitor->waiting_time_minutes ?? 'N/A' }} min
                            </span>
                        </td>
                        <td>{!! $visitor->status_badge !!}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
            <p class="text-muted">No productivity data available for the selected period.</p>
        </div>
        @endif
    </div>
</div>