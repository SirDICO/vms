@extends('layouts.app')

@section('title', 'Check-in Visitor')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Success Message -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div>
                        <strong>Success!</strong> {{ session('success') }}
                        @if(session('visitor_name'))
                            <div class="mt-1">Visitor: <strong>{{ session('visitor_name') }}</strong></div>
                        @endif
                        @if(session('tag_number'))
                            <div class="mt-1">Tag Number: <strong class="badge bg-success">{{ session('tag_number') }}</strong></div>
                        @endif
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Error Message -->
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Validation Errors -->
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <h6 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Page Header -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0"><i class="fas fa-user-check me-2"></i>Visitor Check-in</h4>
                            <small>Register a new visitor to the office</small>
                        </div>
                        <a href="{{ route('receptionist.dashboard') }}" class="btn btn-light">
                            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row g-4">
                <!-- Left Column: Visitor Information -->
                <div class="col-lg-7">
                    <div class="card shadow h-100">
                        <div class="card-header bg-light py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-user-circle me-2 text-primary"></i>Visitor Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <form id="checkinForm" method="POST" action="{{ route('receptionist.checkin.process') }}" autocomplete="off">
                                @csrf
                                
                                <div class="row g-3">
                                    <!-- Basic Information Section -->
                                    <div class="col-12">
                                        <h6 class="border-bottom pb-2 mb-3">
                                            <i class="fas fa-id-card me-2 text-secondary"></i>Basic Information
                                        </h6>
                                    </div>

                                    <!-- Full Name -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">
                                                Full Name <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                <input type="text" 
                                                       class="form-control @error('full_name') is-invalid @enderror" 
                                                       name="full_name" 
                                                       id="full_name"
                                                       value="{{ old('full_name') }}"
                                                       placeholder="Enter visitor's full name"
                                                       required
                                                       autofocus>
                                                @error('full_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <small class="text-muted">Start typing to search previous visitors</small>
                                        </div>
                                    </div>

                                    <!-- Phone Number -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">
                                                Phone Number <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                <input type="tel" 
                                                       class="form-control @error('phone') is-invalid @enderror" 
                                                       name="phone" 
                                                       id="phone"
                                                       value="{{ old('phone') }}"
                                                       placeholder="080xxxxxxxx"
                                                       required>
                                                @error('phone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Email Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                <input type="email" 
                                                       class="form-control @error('email') is-invalid @enderror" 
                                                       name="email" 
                                                       id="email"
                                                       value="{{ old('email') }}"
                                                       placeholder="example@email.com">
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Company -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Company/Organization</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                                                <input type="text" 
                                                       class="form-control" 
                                                       name="company" 
                                                       id="company"
                                                       value="{{ old('company') }}"
                                                       placeholder="Enter company or organization name">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Address</label>
                                            <textarea class="form-control" 
                                                      name="address" 
                                                      id="address"
                                                      rows="2"
                                                      placeholder="Enter full address">{{ old('address') }}</textarea>
                                        </div>
                                    </div>

                                    <!-- Visit Details Section -->
                                    <div class="col-12">
                                        <h6 class="border-bottom pb-2 mb-3">
                                            <i class="fas fa-calendar-check me-2 text-secondary"></i>Visit Details
                                        </h6>
                                    </div>

                                    <!-- Visit Type -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">
                                                Visit Type <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select @error('visit_type') is-invalid @enderror" 
                                                    name="visit_type" 
                                                    required>
                                                <option value="">-- Select --</option>
                                                <option value="official" {{ old('visit_type') == 'official' ? 'selected' : '' }}>
                                                    📋 Official
                                                </option>
                                                <option value="personal" {{ old('visit_type') == 'personal' ? 'selected' : '' }}>
                                                    👤 Personal
                                                </option>
                                            </select>
                                            @error('visit_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- To See -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">
                                                To See <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select @error('to_see_user_id') is-invalid @enderror" 
                                                    name="to_see_user_id" 
                                                    id="to_see_user_id"
                                                    required>
                                                <option value="">-- Select Office Holder --</option>
                                                @foreach($officeHolders as $holder)
                                                    <option value="{{ $holder->id }}" 
                                                            {{ old('to_see_user_id') == $holder->id ? 'selected' : '' }}>
                                                        {{$holder->rank}} {{$holder->name}} - {{$holder->appointment }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('to_see_user_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted d-block mt-1" id="officeHolderInfo"></small>
                                        </div>
                                    </div>

                                    <!-- Purpose -->
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">
                                                Purpose of Visit <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control @error('purpose') is-invalid @enderror" 
                                                      name="purpose" 
                                                      id="purpose"
                                                      rows="3"
                                                      placeholder="Describe the purpose of this visit in detail..."
                                                      required>{{ old('purpose') }}</textarea>
                                            @error('purpose')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Minimum 5 characters</small>
                                        </div>
                                    </div>

                                    <!-- Notes -->
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Additional Notes</label>
                                            <textarea class="form-control" 
                                                      name="notes" 
                                                      id="notes"
                                                      rows="2"
                                                      placeholder="Any special instructions or remarks...">{{ old('notes') }}</textarea>
                                        </div>
                                    </div>

                                    <!-- Hidden fields for tag assignment -->
                                    <input type="hidden" id="assignedTagId" name="tag_id" value="">
                                    <input type="hidden" id="assignedTagNumber" name="tag_number" value="">
                                    <input type="hidden" name="photo_data" id="photo_data" value="{{ old('photo_data') }}">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Actions & Media -->
                <div class="col-lg-5">
                    <!-- Photo Capture Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header bg-light py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-camera me-2 text-success"></i>Visitor Photo (Optional)
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Camera Section -->
                            <div id="cameraSection">
                                <div class="position-relative mb-3">
                                    <video id="video" 
                                           width="100%" 
                                           height="250" 
                                           autoplay 
                                           playsinline
                                           class="rounded bg-dark d-block">
                                    </video>
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-danger">
                                            <i class="fas fa-circle" style="font-size: 8px;"></i> LIVE
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" id="captureBtn" class="btn btn-primary">
                                        <i class="fas fa-camera me-2"></i>Capture Photo
                                    </button>
                                    <button type="button" id="switchCameraBtn" class="btn btn-secondary">
                                        <i class="fas fa-sync-alt me-2"></i>Switch
                                    </button>
                                </div>
                            </div>

                            <!-- Photo Preview -->
                            <div id="photoSection" style="display: none;">
                                <canvas id="canvas" style="display: none;"></canvas>
                                <img id="photo" 
                                     src="" 
                                     alt="Captured photo"
                                     class="img-fluid rounded border border-success border-3 d-block mb-3" 
                                     style="max-height: 250px; width: 100%; object-fit: cover;">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" id="retakeBtn" class="btn btn-warning">
                                        <i class="fas fa-redo me-2"></i>Retake Photo
                                    </button>
                                    <button type="button" id="clearPhotoBtn" class="btn btn-outline-danger">
                                        <i class="fas fa-times me-2"></i>Remove
                                    </button>
                                </div>
                            </div>

                            
                            
                            <div class="alert alert-info mt-3 mb-0">
                                <small>
                                    <i class="fas fa-info-circle me-1"></i>
                                    Photo capture is optional. You can proceed without a photo if the camera is unavailable.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Tag Assignment Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header bg-light py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-tag me-2 text-warning"></i>Tag Assignment
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Search Tag -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Search & Assign Tag <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                    <input type="text" class="form-control" id="tagSearchInput" 
                                           placeholder="Enter tag number (e.g., 001, TAG-001)" 
                                           autocomplete="off">
                                    <button class="btn btn-primary" type="button" onclick="searchAndAssignTag()">
                                        <i class="fas fa-search me-1"></i> Search
                                    </button>
                                </div>
                                <small class="text-muted">Enter the exact tag number as printed on the physical tag</small>
                            </div>

                            <!-- Quick Actions -->
                            <div class="d-flex justify-content-between mb-3">
                                <button type="button" class="btn btn-outline-secondary btn-sm" 
                                        data-bs-toggle="modal" data-bs-target="#registerNewTagModal">
                                    <i class="fas fa-plus me-1"></i> Register New Tag
                                </button>
                                <button type="button" class="btn btn-sm btn-link" onclick="refreshAvailableTags()">
                                    <i class="fas fa-sync-alt me-1"></i> Refresh Tags
                                </button>
                            </div>

                            <!-- Tag Information Display -->
                            <div id="tagInfo" style="display: none;" class="mt-3">
                                <div class="alert alert-success">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-2">
                                                <i class="fas fa-check-circle me-2"></i> Tag Found
                                            </h6>
                                            <div class="row">
                                                <div class="col-6">
                                                    <small class="text-muted">Number:</small>
                                                    <p class="mb-1"><strong id="tagInfoNumber"></strong></p>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Color:</small>
                                                    <p class="mb-1" id="tagInfoColor"></p>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Status:</small>
                                                    <p class="mb-1" id="tagInfoStatus"></p>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Usage:</small>
                                                    <p class="mb-1" id="tagInfoUsage"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearTagSelection()">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Error Display -->
                            <div id="tagError" style="display: none;" class="mt-3">
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <span id="tagErrorMessage"></span>
                                </div>
                            </div>

                            <!-- Quick Available Tags -->
                            <div class="mt-3">
                                <h6 class="border-bottom pb-2 mb-2">Available Tags</h6>
                                <div id="quickTagsList">
                                    <div class="text-center py-2">
                                        <div class="spinner-border spinner-border-sm" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <small class="text-muted ms-2">Loading available tags...</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Card -->
                    <div class="card shadow mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-body text-white">
                            <h6 class="card-title mb-3">
                                <i class="fas fa-chart-line me-2"></i>Today's Statistics
                            </h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="text-center p-3 bg-white bg-opacity-25 rounded">
                                        <div class="display-6 fw-bold">{{ $todayCount }}</div>
                                        <small>Total Visitors</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center p-3 bg-white bg-opacity-25 rounded">
                                        <div class="display-6 fw-bold">{{ $waitingCount }}</div>
                                        <small>Currently Waiting</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Section -->
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" form="checkinForm" class="btn btn-success btn-lg shadow" id="submitBtn">
                                    <i class="fas fa-check-circle me-2"></i>Complete Check-in
                                </button>
                                <button type="reset" form="checkinForm" class="btn btn-outline-secondary" id="resetBtn">
                                    <i class="fas fa-redo me-2"></i>Clear Form
                                </button>
                            </div>
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Processing time: ~10 seconds
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<!-- Previous Visitors Modal -->
<div class="modal fade" id="previousVisitorsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-history me-2"></i>Previous Visitors
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="previousVisitorsList" class="list-group"></div>
            </div>
        </div>
    </div>
</div>

<!-- Register New Tag Modal -->
<div class="modal fade" id="registerNewTagModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i> Quick Tag Registration
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="quickRegisterTagForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Tag Number *</label>
                        <input type="text" class="form-control" name="tag_number" id="quickTagNumber"
                               placeholder="Enter tag number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select class="form-select" name="color">
                            <option value="">Select Color</option>
                            <option value="red">Red</option>
                            <option value="blue">Blue</option>
                            <option value="green">Green</option>
                            <option value="yellow">Yellow</option>
                            <option value="purple">Purple</option>
                            <option value="orange">Orange</option>
                            <option value="pink">Pink</option>
                            <option value="black">Black</option>
                            <option value="white">White</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="quickRegisterAndAssignTag()">
                    <i class="fas fa-plus-circle me-1"></i> Register & Assign
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-label {
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        border-right: 0;
    }
    
    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    #video {
        object-fit: cover;
    }
    
    .card {
        border-radius: 0.5rem;
        border: 1px solid rgba(0,0,0,0.125);
    }
    
    .btn {
        border-radius: 0.375rem;
        font-weight: 500;
    }
    
    .previous-visitor-item {
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .previous-visitor-item:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.125);
    }
    
    .border-section {
        border-left: 4px solid #667eea;
        padding-left: 1rem;
    }
    
    #quickTagsList .btn {
        margin: 2px;
        font-size: 0.85rem;
        padding: 0.25rem 0.5rem;
    }
    
    #tagInfo, #tagError {
        animation: slideDown 0.3s ease-in-out;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Camera functionality (same as before)
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const photo = document.getElementById('photo');
    const captureBtn = document.getElementById('captureBtn');
    const retakeBtn = document.getElementById('retakeBtn');
    const clearPhotoBtn = document.getElementById('clearPhotoBtn');
    const switchCameraBtn = document.getElementById('switchCameraBtn');
    const cameraSection = document.getElementById('cameraSection');
    const photoSection = document.getElementById('photoSection');
    const photoDataInput = document.getElementById('photo_data');
    const submitBtn = document.getElementById('submitBtn');
    const resetBtn = document.getElementById('resetBtn');
    const form = document.getElementById('checkinForm');

    let stream = null;
    let facingMode = 'user';

    // Initialize camera
    async function startCamera() {
        try {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }

            stream = await navigator.mediaDevices.getUserMedia({
                video: { 
                    facingMode: facingMode,
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                },
                audio: false
            });

            video.srcObject = stream;
        } catch (error) {
            cameraSection.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Camera unavailable</strong><br>
                    <small>${error.message || 'Unable to access camera. You can still proceed without a photo.'}</small>
                </div>
            `;
        }
    }

    // Capture photo
    if (captureBtn) {
        captureBtn.addEventListener('click', function() {
            try {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                const context = canvas.getContext('2d');
                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                const imageData = canvas.toDataURL('image/jpeg', 0.85);
                
                photo.src = imageData;
                photoDataInput.value = imageData;

                cameraSection.style.display = 'none';
                photoSection.style.display = 'block';

                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    stream = null;
                }
            } catch (error) {
                alert('Failed to capture photo. Please try again.');
            }
        });
    }

    // Retake photo
    if (retakeBtn) {
        retakeBtn.addEventListener('click', function() {
            photoDataInput.value = '';
            photo.src = '';
            cameraSection.style.display = 'block';
            photoSection.style.display = 'none';
            startCamera();
        });
    }

    // Clear photo
    if (clearPhotoBtn) {
        clearPhotoBtn.addEventListener('click', function() {
            photoDataInput.value = '';
            photo.src = '';
            cameraSection.style.display = 'block';
            photoSection.style.display = 'none';
            startCamera();
        });
    }

    // Switch camera
    if (switchCameraBtn) {
        switchCameraBtn.addEventListener('click', function() {
            facingMode = facingMode === 'user' ? 'environment' : 'user';
            startCamera();
        });
    }

    // Reset form
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            photoDataInput.value = '';
            photo.src = '';
            photoSection.style.display = 'none';
            cameraSection.style.display = 'block';
            startCamera();
        });
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        // Validate tag assignment
        const tagId = document.getElementById('assignedTagId').value;
        if (!tagId) {
            e.preventDefault();
            alert('Please assign a tag to the visitor before checking in.');
            return false;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing Check-in...';
    });

    // Search previous visitors
    let searchTimeout;
    const nameInput = document.getElementById('full_name');
    const phoneInput = document.getElementById('phone');

    async function searchPreviousVisitors(query) {
        if (query.length < 3) return;

        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(async () => {
            try {
                const response = await fetch(`/receptionist/visitors/search?q=${encodeURIComponent(query)}`);
                const visitors = await response.json();

                if (visitors.length > 0) {
                    showPreviousVisitors(visitors);
                }
            } catch (error) {
                console.error('Search error:', error);
            }
        }, 500);
    }

    function showPreviousVisitors(visitors) {
        const listDiv = document.getElementById('previousVisitorsList');
        listDiv.innerHTML = '';

        visitors.forEach(visitor => {
            const item = document.createElement('div');
            item.className = 'list-group-item list-group-item-action previous-visitor-item';
            item.innerHTML = `
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1">${visitor.full_name}</h6>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>Recent visitor
                    </small>
                </div>
                <p class="mb-1"><i class="fas fa-phone me-2"></i>${visitor.phone}</p>
                ${visitor.email ? `<small class="text-muted"><i class="fas fa-envelope me-2"></i>${visitor.email}</small><br>` : ''}
                ${visitor.company ? `<small class="text-muted"><i class="fas fa-building me-2"></i>${visitor.company}</small>` : ''}
            `;

            item.addEventListener('click', function() {
                document.getElementById('full_name').value = visitor.full_name;
                document.getElementById('phone').value = visitor.phone;
                if (visitor.email) document.getElementById('email').value = visitor.email;
                if (visitor.company) document.getElementById('company').value = visitor.company;
                if (visitor.address) document.getElementById('address').value = visitor.address;

                bootstrap.Modal.getInstance(document.getElementById('previousVisitorsModal')).hide();
            });

            listDiv.appendChild(item);
        });

        const modal = new bootstrap.Modal(document.getElementById('previousVisitorsModal'));
        modal.show();
    }

    nameInput.addEventListener('input', function() {
        searchPreviousVisitors(this.value);
    });

    phoneInput.addEventListener('input', function() {
        searchPreviousVisitors(this.value);
    });

    // Load office holder info
    document.getElementById('to_see_user_id').addEventListener('change', async function() {
        const holderId = this.value;
        const infoDiv = document.getElementById('officeHolderInfo');

        if (!holderId) {
            infoDiv.textContent = '';
            return;
        }

        try {
            const response = await fetch(`/receptionist/office-holder/${holderId}/info`);
            const data = await response.json();

            infoDiv.innerHTML = `
                <i class="fas fa-info-circle me-1"></i>
                Today: <strong>${data.today_visitors}</strong> visitors | 
                Waiting: <strong>${data.waiting_visitors}</strong>
            `;
        } catch (error) {
            console.error('Error loading office holder info:', error);
        }
    });

    // Start camera on page load
    startCamera();

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
    });

    // Auto-focus first field
    setTimeout(() => {
        nameInput.focus();
    }, 300);
});

// Tag functionality
let currentTag = null;

function searchAndAssignTag() {
    const tagNumber = $('#tagSearchInput').val().trim();
    
    if (!tagNumber) {
        showTagError('Please enter a tag number');
        return;
    }
    
    hideTagInfo();
    hideTagError();
    
    // Show loading state
    $('#tagSearchInput').prop('disabled', true);
    
    $.ajax({
        url: '{{ route("receptionist.tags.search") }}',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            tag_number: tagNumber
        },
        success: function(response) {
            if (response.success) {
                const tag = response.tag;
                
                // Check if tag is available
                if (!tag.is_available) {
                    let errorMsg = `Tag ${tag.tag_number} is currently ${tag.status}`;
                    if (tag.current_visitor) {
                        errorMsg += ` (assigned to ${tag.current_visitor.name})`;
                    }
                    showTagError(errorMsg + '. Please choose another tag.');
                    $('#tagSearchInput').prop('disabled', false);
                    return;
                }
                
                // Tag is available - assign it
                currentTag = tag;
                displayTagInfo(tag);
                
                // Set hidden form fields
                $('#assignedTagId').val(tag.id);
                $('#assignedTagNumber').val(tag.tag_number);
                
                console.log('Tag assigned:', tag.tag_number, 'ID:', tag.id);
            }
            $('#tagSearchInput').prop('disabled', false);
        },
        error: function(xhr) {
            $('#tagSearchInput').prop('disabled', false);
            const message = xhr.responseJSON?.message || 'Tag not found in system';
            showTagError(message + '. Would you like to register this tag?');
            
            // Pre-fill the quick register form
            $('#quickTagNumber').val(tagNumber);
        }
    });
}

function displayTagInfo(tag) {
    $('#tagInfoNumber').text(tag.tag_number);
    
    // Display color
    const colorHtml = tag.color 
        ? `<span class="badge" style="background-color: ${tag.color}">${tag.color}</span>`
        : '<span class="text-muted">N/A</span>';
    $('#tagInfoColor').html(colorHtml);
    
    $('#tagInfoStatus').html('<span class="badge bg-success">Available</span>');
    $('#tagInfoUsage').text(tag.usage_count + ' times');
    
    $('#tagInfo').slideDown();
}

function clearTagSelection() {
    currentTag = null;
    $('#tagSearchInput').val('');
    $('#assignedTagId').val('');
    $('#assignedTagNumber').val('');
    hideTagInfo();
    hideTagError();
    console.log('Tag selection cleared');
}

function showTagError(message) {
    $('#tagErrorMessage').text(message);
    $('#tagError').slideDown();
}

function hideTagError() {
    $('#tagError').slideUp();
}

function hideTagInfo() {
    $('#tagInfo').slideUp();
}

function refreshAvailableTags() {
    $('#quickTagsList').html(`
        <div class="text-center py-2">
            <div class="spinner-border spinner-border-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <small class="text-muted ms-2">Loading available tags...</small>
        </div>
    `);
    
    $.ajax({
        url: '{{ route("receptionist.tags.available") }}',
        method: 'GET',
        success: function(response) {
            if (response.success && response.tags.length > 0) {
                let html = '<div class="d-flex flex-wrap gap-2">';
                
                const tagsToShow = response.tags.slice(0, 20);
                tagsToShow.forEach(tag => {
                    html += `
                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                onclick="selectQuickTag('${tag.tag_number}', ${tag.id})">
                            ${tag.tag_number}
                        </button>
                    `;
                });
                
                if (response.tags.length > 20) {
                    html += `<small class="text-muted align-self-center">... and ${response.tags.length - 20} more</small>`;
                }
                
                html += '</div>';
                $('#quickTagsList').html(html);
            } else {
                $('#quickTagsList').html(`
                    <div class="alert alert-warning py-2 mb-0">
                        <small><i class="fas fa-exclamation-triangle me-1"></i> No available tags found. Please register new tags.</small>
                    </div>
                `);
            }
        },
        error: function() {
            $('#quickTagsList').html(`
                <div class="alert alert-danger py-2 mb-0">
                    <small><i class="fas fa-times-circle me-1"></i> Failed to load tags</small>
                </div>
            `);
        }
    });
}

function selectQuickTag(tagNumber, tagId) {
    $('#tagSearchInput').val(tagNumber);
    searchAndAssignTag();
}

function quickRegisterAndAssignTag() {
    const formData = $('#quickRegisterTagForm').serialize();
    
    $.ajax({
        url: '{{ route("receptionist.tags.register") }}',
        method: 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                alert('Tag registered successfully!');
                $('#registerNewTagModal').modal('hide');
                
                // Clear form
                $('#quickRegisterTagForm')[0].reset();
                
                // Select the newly registered tag
                $('#tagSearchInput').val(response.tag.tag_number);
                searchAndAssignTag();
                
                // Refresh available tags list
                refreshAvailableTags();
            }
        },
        error: function(xhr) {
            alert('Failed to register tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
        }
    });
}

// Allow search on Enter key
$('#tagSearchInput').on('keypress', function(e) {
    if (e.which === 13) {
        e.preventDefault();
        searchAndAssignTag();
    }
});

// Form validation before submission
$('#checkinForm').on('submit', function(e) {
    const tagId = $('#assignedTagId').val();
    
    if (!tagId) {
        e.preventDefault();
        alert('Please search and assign a tag to the visitor before checking in.');
        
        // Scroll to tag section
        $('html, body').animate({
            scrollTop: $('#tagSearchInput').offset().top - 100
        }, 500);
        
        // Focus on tag search input
        $('#tagSearchInput').focus();
        
        return false;
    }
    
    // Additional validation message
    const submitBtn = $('#submitBtn');
    submitBtn.prop('disabled', true);
    submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing Check-in...');
    
    return true; // Allow form submission
});

// Load available tags on page load
$(document).ready(function() {
    refreshAvailableTags();
    
    console.log('Tag assignment system initialized');
});
</script>
@endpush