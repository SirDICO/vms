<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Waiting Times Analysis - Custom Report</h5>
        <small class="text-muted">
            Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
            @if(isset($groupBy) && $groupBy)
                | Grouped by: {{ ucfirst($groupBy) }}
            @endif
        </small>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h4>{{ $avgWaitTime ? round($avgWaitTime) : 0 }}</h4>
                        <small class="text-muted">Average Wait (minutes)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h4>{{ $maxWaitTime ? round($maxWaitTime) : 0 }}</h4>
                        <small class="text-muted">Max Wait (minutes)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h4>{{ $minWaitTime ? round($minWaitTime) : 0 }}</h4>
                        <small class="text-muted">Min Wait (minutes)</small>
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
                        <th>Average Wait (min)</th>
                        <th>Visit Count</th>
                        <th>Trend</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    @php
                        $avgWait = $item->avg_wait ?? ($item['avg_wait'] ?? 0);
                        $count = $item->count ?? ($item['count'] ?? 0);
                        $groupValue = $item->{$groupBy} ?? ($item[$groupBy] ?? 'N/A');
                    @endphp
                    <tr>
                        <td>{{ $groupValue }}</td>
                        <td>
                            <span class="badge {{ $avgWait > 30 ? 'bg-danger' : ($avgWait > 15 ? 'bg-warning' : 'bg-success') }}">
                                {{ round($avgWait) }} min
                            </span>
                        </td>
                        <td>{{ $count }}</td>
                        <td>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar {{ $avgWait > 30 ? 'bg-danger' : ($avgWait > 15 ? 'bg-warning' : 'bg-success') }}" 
                                     role="progressbar" 
                                     style="width: {{ min(($avgWait / ($data->max('avg_wait') ?: 1)) * 100, 100) }}%">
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
                        <th>Wait Time (min)</th>
                        <th>Check-in Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $visitor)
                    <tr>
                        <td>{{ $visitor->full_name }}</td>
                        <td>
                            <span class="badge {{ $visitor->waiting_time_minutes > 30 ? 'bg-danger' : 'bg-warning' }}">
                                {{ $visitor->waiting_time_minutes }} min
                            </span>
                        </td>
                        <td>{{ $visitor->check_in_time ? $visitor->check_in_time->format('M d, h:i A') : 'N/A' }}</td>
                        <td>{!! $visitor->status_badge !!}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-clock fa-3x text-muted mb-3"></i>
            <p class="text-muted">No waiting time data available for the selected period.</p>
        </div>
        @endif
    </div>
</div>