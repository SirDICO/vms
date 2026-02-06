<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Visitor Summary - Custom Report</h5>
        <small class="text-muted">
            Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
            @if(isset($groupBy) && $groupBy)
                | Grouped by: {{ ucfirst($groupBy) }}
            @endif
        </small>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $totalVisitors }}</h3>
                        <small>Total Visitors</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $completed }}</h3>
                        <small>Completed</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $waiting }}</h3>
                        <small>Waiting</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $cancelled }}</h3>
                        <small>Cancelled</small>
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
                        <th>Visitor Count</th>
                        <th>Percentage</th>
                        <th>Trend</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    @php
                        $count = $item->count ?? ($item['count'] ?? 0);
                        $groupValue = $item->{$groupBy} ?? ($item[$groupBy] ?? 'N/A');
                        $percentage = $totalVisitors > 0 ? ($count / $totalVisitors) * 100 : 0;
                    @endphp
                    <tr>
                        <td>{{ $groupValue }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $count }}</span>
                        </td>
                        <td>{{ round($percentage) }}%</td>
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
                        <th>Company</th>
                        <th>Visit Type</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $visitor)
                    <tr>
                        <td>{{ $visitor->full_name }}</td>
                        <td>{{ $visitor->company ?? 'N/A' }}</td>
                        <td>{!! $visitor->visit_type_badge !!}</td>
                        <td>{!! $visitor->status_badge !!}</td>
                        <td>{{ $visitor->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-users fa-3x text-muted mb-3"></i>
            <p class="text-muted">No visitor data available for the selected period.</p>
        </div>
        @endif
    </div>
</div>