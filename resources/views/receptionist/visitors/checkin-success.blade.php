@extends('layouts.app')

@section('title', 'Check-in Successful - VMS')

@section('page-title', 'Check-in Successful')
@section('page-description', 'Visitor details and badge')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-check-circle me-2"></i>Visitor Checked In Successfully!
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="fas fa-user-check fa-4x text-success mb-3"></i>
                    <h3>{{ $visitor->full_name }}</h3>
                    <p class="text-muted">Visitor Code: {{ $visitor->visitor_code }}</p>
                </div>
                
                <div class="visitor-badge mb-4 p-4 border rounded bg-light">
                    <h5 class="mb-3">VISITOR BADGE</h5>
                    <h4 class="text-primary">{{ $visitor->visitor_tag_number }}</h4>
                    <p class="mb-1"><strong>{{ $visitor->full_name }}</strong></p>
                    <p class="mb-1">{{ $visitor->company ?? 'Guest' }}</p>
                    <p class="mb-1">To See: {{ $visitor->officeHolder->name }}</p>
                    <p class="text-muted">Check-in: {{ $visitor->check_in_time->format('h:i A') }}</p>
                </div>
                
                @if($visitor->live_image_path)
                <div class="mb-4">
                    <h6>Captured Photo</h6>
                    <img src="{{ Storage::url($visitor->live_image_path) }}" 
                         class="img-thumbnail" 
                         style="max-height: 200px;">
                </div>
                @endif
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Visitor Details</h6>
                                <p class="mb-1"><small>Phone: {{ $visitor->phone }}</small></p>
                                <p class="mb-1"><small>Purpose: {{ Str::limit($visitor->purpose, 50) }}</small></p>
                                <p class="mb-0"><small>Type: {{ ucfirst($visitor->visit_type) }}</small></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Host Details</h6>
                                <p class="mb-1"><small>{{ $visitor->officeHolder->full_title }}</small></p>
                                <p class="mb-1"><small>{{ $visitor->officeHolder->department }}</small></p>
                                <p class="mb-0">
                                    <small>
                                        <i class="fas fa-phone"></i> {{ $visitor->officeHolder->office_phone_number }}
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="fas fa-print me-2"></i> Print Badge
                    </button>
                    <a href="{{ route('receptionist.checkin') }}" class="btn btn-success">
                        <i class="fas fa-user-plus me-2"></i> Check-in Another
                    </a>
                    <a href="{{ route('receptionist.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .navbar, .sidebar, .footer, .no-print {
        display: none !important;
    }
    
    .visitor-badge {
        border: 2px solid #000 !important;
        background: #fff !important;
    }
    
    body {
        background: #fff !important;
    }
}
</style>
@endsection