@extends('layouts.app')

@section('title', 'Edit Visitor - VMS')

@section('page-title', 'Edit Visitor')
@section('page-description', 'Update visitor information')

@section('header-actions')
<a href="{{ route('admin.visitors.show', $visitor->id) }}" class="btn btn-outline-primary">
    <i class="fas fa-arrow-left me-1"></i> Back to Details
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Visitor Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.visitors.update', $visitor->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" 
                                   value="{{ old('full_name', $visitor->full_name) }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="{{ old('email', $visitor->email) }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-control" 
                                   value="{{ old('phone', $visitor->phone) }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company</label>
                            <input type="text" name="company" class="form-control" 
                                   value="{{ old('company', $visitor->company) }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $visitor->address) }}</textarea>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Purpose *</label>
                            <textarea name="purpose" class="form-control" rows="2" required>{{ old('purpose', $visitor->purpose) }}</textarea>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Office Holder *</label>
                            <select name="to_see_user_id" class="form-select" required>
                                <option value="">Select Office Holder</option>
                                @foreach($officeHolders as $holder)
                                <option value="{{ $holder->id }}" 
                                    {{ old('to_see_user_id', $visitor->to_see_user_id) == $holder->id ? 'selected' : '' }}>
                                    {{ $holder->full_title }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Visit Type *</label>
                            <select name="visit_type" class="form-select" required>
                                <option value="official" {{ old('visit_type', $visitor->visit_type) == 'official' ? 'selected' : '' }}>
                                    Official
                                </option>
                                <option value="personal" {{ old('visit_type', $visitor->visit_type) == 'personal' ? 'selected' : '' }}>
                                    Personal
                                </option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="scheduled" {{ old('status', $visitor->status) == 'scheduled' ? 'selected' : '' }}>
                                    Scheduled
                                </option>
                                <option value="waiting" {{ old('status', $visitor->status) == 'waiting' ? 'selected' : '' }}>
                                    Waiting
                                </option>
                                <option value="checked_in" {{ old('status', $visitor->status) == 'checked_in' ? 'selected' : '' }}>
                                    Checked In
                                </option>
                                <option value="in_meeting" {{ old('status', $visitor->status) == 'in_meeting' ? 'selected' : '' }}>
                                    In Meeting
                                </option>
                                <option value="checked_out" {{ old('status', $visitor->status) == 'checked_out' ? 'selected' : '' }}>
                                    Checked Out
                                </option>
                                <option value="no_show" {{ old('status', $visitor->status) == 'no_show' ? 'selected' : '' }}>
                                    No Show
                                </option>
                                <option value="cancelled" {{ old('status', $visitor->status) == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $visitor->notes) }}</textarea>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.visitors.show', $visitor->id) }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Visitor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Visitor Info Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Current Information</h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-5">Visitor Code:</dt>
                    <dd class="col-sm-7">{{ $visitor->visitor_code }}</dd>
                    
                    <dt class="col-sm-5">Tag Number:</dt>
                    <dd class="col-sm-7">{{ $visitor->visitor_tag_number ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-5">Created:</dt>
                    <dd class="col-sm-7">{{ $visitor->created_at->format('M d, Y h:i A') }}</dd>
                    
                    <dt class="col-sm-5">Last Updated:</dt>
                    <dd class="col-sm-7">{{ $visitor->updated_at->format('M d, Y h:i A') }}</dd>
                </dl>
                
                <hr>
                
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Changing status will create an activity log entry.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection