<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Meeting Analysis - Custom Report</h5>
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
                <div class="card bg-primary text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $totalMeetings }}</h3>
                        <small>Total Meetings</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $successful }}</h3>
                        <small>Successful</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center py-3">
                        <h3>{{ $needsFollowUp }}</h3>
                        <small>Needs Follow-up</small>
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
                        <th>Percentage</th>
                        <th>Trend</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    @php
                        $count = $item->count ?? ($item['count'] ?? 0);
                        $groupValue = $item->{$groupBy} ?? ($item[$groupBy] ?? 'N/A');
                        $percentage = $totalMeetings > 0 ? ($count / $totalMeetings) * 100 : 0;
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
                        <th>Date</th>
                        <th>Visitor</th>
                        <th>Meeting Type</th>
                        <th>Outcome</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $note)
                    <tr>
                        <td>{{ $note->created_at->format('M d, Y') }}</td>
                        <td>{{ $note->visitor->full_name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $note->meeting_type_text }}</span>
                        </td>
                        <td>
                            @if($note->meeting_outcome)
                                {!! $note->outcome_badge !!}
                            @else
                                <span class="badge bg-secondary">Not set</span>
                            @endif
                        </td>
                        <td>{{ Str::limit($note->notes, 50) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
            <p class="text-muted">No meeting data available for the selected period.</p>
        </div>
        @endif
    </div>
</div>