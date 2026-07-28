@extends('admin.layouts.main')

@section('title', 'Driver Profile')

@section('content')
    <div class="container-fluid position-relative">
        <div class="d-flex align-items-center mb-3" style="gap: 1rem;">
            <h4 class="mb-0">{{ $driver->name }}</h4>
            <span class="text-muted small">Added on {{ $driver->created_at->format('d.m.Y') }}</span>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="avatar-sm mx-auto mb-3">
                            @php 
                                $profilePic = $driver->avatar ?: ($profile->profile_picture ?? null);
                                $avatarUrl = ($profilePic && file_exists(storage_path('app/public/'.$profilePic))) 
                                    ? asset('storage/'.$profilePic) 
                                    : 'https://ui-avatars.com/api/?name='.urlencode($driver->name).'&background=ff6a00&color=ffffff&size=256'; 
                            @endphp
                            <img src="{{ $avatarUrl }}"
                                 class="rounded-circle img-thumbnail"
                                 alt="{{ $driver->name }}"
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        <form id="avatarForm" action="{{ route('admin.drivers.avatar', $driver->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" id="avatarActiveTab" value="personal">
                            @can('driver.avatar_update')
                            <button type="button" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center"
                                onclick="event.preventDefault(); document.getElementById('changePhoto').click();">
                                <i class="far fa-image me-2" style="margin-right: .5rem;"></i>
                                <span>Change Profile Image</span>
                            </button>
                            <input type="file" id="changePhoto" name="avatar" class="d-none" accept="image/*">
                            @endcan
                        </form>
                    </div>
                </div>

                <div class="card mt-4 shadow-sm border-0">
                    <div class="card-body">
                        <label class="form-label small text-muted">Role</label>
                        <div class="form-select mb-3">Driver</div>
                        <a href="{{ route('admin.drivers.download-summary', $driver->id) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 d-flex align-items-center justify-content-center">
                            <i class="fas fa-file-pdf me-2"></i>
                            <span>Download Driver info</span>
                        </a>

                    </div>
                </div>

            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <ul class="nav nav-tabs" id="driverProfileTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="personal-tab" data-toggle="tab"
                                    data-target="#personalTab" type="button" role="tab" aria-controls="personalTab"
                                    aria-selected="true">Personal Info</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="driving-tab" data-toggle="tab" data-target="#drivingTab"
                                    type="button" role="tab" aria-controls="drivingTab" aria-selected="false">Driving
                                    Info</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="documents-tab" data-toggle="tab"
                                    data-target="#documentsTab" type="button" role="tab" aria-controls="documentsTab"
                                    aria-selected="false">Documents</button>
                            </li>
                        </ul>
                        <div class="tab-content pt-3" id="driverProfileTabsContent">
                            {{-- Personal Info Tab --}}
                            <div class="tab-pane fade show active" id="personalTab" role="tabpanel"
                                aria-labelledby="personal-tab">
                                <h6 class="text-muted mb-3">Personal Information</h6>
                                <hr class="mt-0 mb-3">
                                <div id="driverPersonalView">
                                    <div class="mb-3">
                                        <div class="text-muted small">Full Name</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">{{ $driver->name }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">Date of Birth</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $profile->date_of_birth ? $profile->date_of_birth->format('d M Y') : '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">Email Address</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $driver->email ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">Phone Number</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $driver->phone ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">NID Number</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $profile->nid_number ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">Present Address</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $profile->present_address ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">Permanent Address</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $profile->permanent_address ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">Emergency Contact</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $profile->emergency_contact ?? '-' }}
                                        </div>
                                    </div>
                                    @can('driver.edit')
                                    <button id="editPersonalBtn" class="btn btn-primary position-absolute"
                                        style="top: 1rem; right: 1rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    @endcan
                                </div>
                                <div id="driverPersonalEdit" class="d-none">
                                    <form action="{{ route('admin.drivers.update-profile', $driver->id) }}"
                                        method="POST">
                                        @csrf
                                        <input type="hidden" name="tab" value="personal">

                                        {{-- Show validation errors for personal tab --}}
                                        @php
                                            $personalFields = ['name','email','phone','date_of_birth','nid_number','present_address','permanent_address','emergency_contact'];
                                            $hasPersonalErrors = false;
                                            foreach ($errors->keys() as $k) { if (in_array($k, $personalFields)) { $hasPersonalErrors = true; break; } }
                                        @endphp
                                        @if ($hasPersonalErrors)
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $err)
                                                        <li>{{ $err }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div class="row g-3">
                                            <!-- User fields -->
                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">Full Name</label>
                                                <input type="text" name="name" class="form-control"
                                                    value="{{ old('name', $driver->name) }}" required>
                                                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">Email Address</label>
                                                <input type="email" name="email" class="form-control" readonly
                                                    value="{{ old('email', $driver->email) }}" required>
                                                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">Phone Number</label>
                                                <input type="text" name="phone" class="form-control"
                                                    value="{{ old('phone', $driver->phone) }}">
                                                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">Date of Birth</label>
                                                <input type="date" name="date_of_birth" class="form-control"
                                                    value="{{ old('date_of_birth', $profile->date_of_birth ? $profile->date_of_birth->format('Y-m-d') : '') }}">
                                                @error('date_of_birth') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>

                                            <!-- Profile personal fields -->
                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">NID Number</label>
                                                <input type="text" name="nid_number" class="form-control"
                                                    value="{{ old('nid_number', $profile->nid_number) }}">
                                                @error('nid_number') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small text-muted">Present Address</label>
                                                <textarea name="present_address" class="form-control" rows="2">{{ old('present_address', $profile->present_address) }}</textarea>
                                                @error('present_address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small text-muted">Permanent Address</label>
                                                <textarea name="permanent_address" class="form-control" rows="2">{{ old('permanent_address', $profile->permanent_address) }}</textarea>
                                                @error('permanent_address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">Emergency Contact</label>
                                                <input type="text" name="emergency_contact" class="form-control"
                                                    value="{{ old('emergency_contact', $profile->emergency_contact) }}">
                                                @error('emergency_contact') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="mt-3 d-flex" style="gap: .75rem;">
                                            <button type="submit" class="btn btn-success">Save</button>
                                            <button type="button" id="cancelEditPersonalBtn"
                                                class="btn btn-light border">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- Driving Info Tab --}}
                            <div class="tab-pane fade" id="drivingTab" role="tabpanel"
                                aria-labelledby="driving-tab">
                                <h6 class="text-muted mb-3">Driving Information</h6>
                                <hr class="mt-0 mb-3">
                                @php
                                    $ref1 = $references->firstWhere('reference_number', 1) ?? null;
                                    $ref2 = $references->firstWhere('reference_number', 2) ?? null;
                                    $drivingLocation =
                                        ($locationPreference->from_location ?? null) ?: ($profile->preferred_city ?? null);
                                @endphp
                                <div id="driverDrivingView">
                                    <div class="mb-3">
                                        <div class="text-muted small">Driving License Number</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $profile->drivers_license ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">License Expiry Date</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $profile->drivers_license_expiry ? $profile->drivers_license_expiry->format('d M Y') : '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">Years of Experience</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $profile->years_of_experience ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-muted small">Driving Location</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $drivingLocation ?? '-' }}
                                        </div>
                                    </div>
                                    {{-- Language and notification preferences removed from Driving info view (managed elsewhere) --}}

                                    <h6 class="text-muted mt-4 mb-2">References</h6>
                                    <div class="mb-2">
                                        <div class="text-muted small">Reference 1</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $ref1->name ?? '-' }}
                                        </div>
                                        <div class="text-muted small">
                                            Relation: {{ $ref1->relation ?? '-' }} |
                                            Contact: {{ $ref1->contact_number ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <div class="text-muted small">Reference 2</div>
                                        <div class="fw-semibold" style="font-size: 1.05rem;">
                                            {{ $ref2->name ?? '-' }}
                                        </div>
                                        <div class="text-muted small">
                                            Relation: {{ $ref2->relation ?? '-' }} |
                                            Contact: {{ $ref2->contact_number ?? '-' }}
                                        </div>
                                    </div>

                                    @can('driver.edit')
                                    <button id="editDrivingBtn" class="btn btn-primary position-absolute"
                                        style="top: 1rem; right: 1rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    @endcan
                                </div>

                                <div id="driverDrivingEdit" class="d-none">
                                    <form action="{{ route('admin.drivers.update-profile', $driver->id) }}"
                                        method="POST">
                                        @csrf
                                        <input type="hidden" name="tab" value="driving">

                                        {{-- Show validation errors for driving tab --}}
                                        @php
                                            $drivingFields = ['years_of_experience','language_preference','drivers_license','drivers_license_expiry','driving_state_id','reference1_name','reference1_relation','reference1_contact','reference2_name','reference2_relation','reference2_contact'];
                                            $hasDrivingErrors = false;
                                            foreach ($errors->keys() as $k) { if (in_array($k, $drivingFields)) { $hasDrivingErrors = true; break; } }
                                        @endphp
                                        @if ($hasDrivingErrors)
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $err)
                                                        <li>{{ $err }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">Driving License Number</label>
                                                <input type="text" name="drivers_license" class="form-control"
                                                    value="{{ old('drivers_license', $profile->drivers_license) }}">
                                                @error('drivers_license') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">License Expiry Date</label>
                                                <input type="date" name="drivers_license_expiry" class="form-control"
                                                    value="{{ old('drivers_license_expiry', $profile->drivers_license_expiry ? $profile->drivers_license_expiry->format('Y-m-d') : '') }}">
                                                @error('drivers_license_expiry') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">Years of Experience</label>
                                                <input type="number" min="0" name="years_of_experience"
                                                    class="form-control"
                                                    value="{{ old('years_of_experience', $profile->years_of_experience) }}">
                                                @error('years_of_experience') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label small text-muted">Driving Location</label>
                                                <select name="driving_state_id" class="form-control">
                                                    <option value="">Select location</option>
                                                    @foreach ($drivingStates as $state)
                                                        <option value="{{ $state->id }}"
                                                            @selected(old('driving_state_id', $selectedDrivingStateId) == $state->id)>
                                                            {{ $state->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('driving_state_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>

                                            {{-- Language and notification preference inputs removed from Driving edit form --}}

                                            <div class="col-12">
                                                <h6 class="text-muted mt-3 mb-2">Reference 1</h6>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small text-muted">Name</label>
                                                <input type="text" name="reference1_name" class="form-control"
                                                    value="{{ old('reference1_name', $ref1->name ?? '') }}">
                                                @error('reference1_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small text-muted">Relation</label>
                                                <input type="text" name="reference1_relation" class="form-control"
                                                    value="{{ old('reference1_relation', $ref1->relation ?? '') }}">
                                                @error('reference1_relation') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small text-muted">Contact</label>
                                                <input type="text" name="reference1_contact" class="form-control"
                                                    value="{{ old('reference1_contact', $ref1->contact_number ?? '') }}">
                                                @error('reference1_contact') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-12">
                                                <h6 class="text-muted mt-3 mb-2">Reference 2 (Optional)</h6>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small text-muted">Name</label>
                                                <input type="text" name="reference2_name" class="form-control"
                                                    value="{{ old('reference2_name', $ref2->name ?? '') }}">
                                                @error('reference2_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small text-muted">Relation</label>
                                                <input type="text" name="reference2_relation" class="form-control"
                                                    value="{{ old('reference2_relation', $ref2->relation ?? '') }}">
                                                @error('reference2_relation') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small text-muted">Contact</label>
                                                <input type="text" name="reference2_contact" class="form-control"
                                                    value="{{ old('reference2_contact', $ref2->contact_number ?? '') }}">
                                                @error('reference2_contact') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="mt-3 d-flex" style="gap: .75rem;">
                                            <button type="submit" class="btn btn-success">Save</button>
                                            <button type="button" id="cancelEditDrivingBtn"
                                                class="btn btn-light border">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="documentsTab" role="tabpanel"
                                aria-labelledby="documents-tab">
                                <div class="text-center mb-2">
                                    <h5 class="mb-1"><i class="far fa-file-alt"></i> Documents</h5>
                                    <div class="text-muted">Upload and manage your verification documents</div>
                                </div>

                                @php
                                    $docRows = [
                                        ['key' => 'license', 'title' => "Driver's License", 'icon' => 'far fa-id-card'],
                                        [
                                            'key' => 'nid',
                                            'title' => 'National Identity Card',
                                            'icon' => 'fas fa-id-badge',
                                        ],
                                        ['key' => 'address', 'title' => 'Proof of Address', 'icon' => 'fas fa-home'],
                                    ];
                                @endphp

                                <div class="p-3" style="background:#f8fafc;border-radius:12px;">
                                    @foreach ($docRows as $row)
                                        @php
                                            $doc = $docMap[$row['key']] ?? null;
                                            $status = $doc->status ?? 'not_uploaded';
                                            $uploadedAt = $doc?->created_at?->format('d/m/Y');
                                            $isPending = $status === 'pending';
                                            $isApproved = $status === 'approved';
                                            $isRejected = $status === 'rejected';
                                            // Badge class per status
                                            $statusBadgeClass = $isApproved
                                                ? 'badge-success'
                                                : ($isPending
                                                    ? 'badge-warning text-dark'
                                                    : ($isRejected
                                                        ? 'badge-danger'
                                                        : 'badge-secondary'));
                                            // Row background per status
                                            $rowStyle = match ($status) {
                                                'approved' => 'background:#eafaf1;border:1px solid #28a74533;',
                                                'pending' => 'background:#fff7e6;border:1px solid #f0ad4e;',
                                                'rejected' => 'background:#fdecea;border:1px solid #f5c2c7;',
                                                default => 'background:#f3f6fb;border:1px solid #e1e7f0;',
                                            };
                                            $buttonLabel = $doc ? 'Replace' : 'Upload';
                                            $buttonIcon = $doc ? 'fas fa-sync-alt' : 'fas fa-upload';
                                            $typeValue = $row['key'];
                                        @endphp
                                        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between p-3 mb-3 doc-row"
                                            style="border-radius:10px; {{ $rowStyle }}">
                                            <div class="d-flex align-items-center" style="gap: 16px;">
                                                <div class="d-inline-flex align-items-center justify-content-center doc-icon"
                                                    style="width:44px;height:44px;border-radius:10px;background:#eef2ff;color:#6b73ff;">
                                                    <i class="{{ $row['icon'] }}"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold" style="font-size:1.05rem;">
                                                        {{ $row['title'] }}</div>
                                                    <div class="text-muted small">
                                                        {{ $doc ? 'Uploaded: ' . $uploadedAt : 'Not uploaded' }}</div>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap align-items-center mt-3 mt-md-0 doc-actions"
                                                style="gap:12px;">
                                                <span class="badge {{ $statusBadgeClass }}"
                                                    style="border-radius:6px;font-size:.75rem;white-space:nowrap;">
                                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                                </span>
                                                <form action="{{ route('admin.drivers.documents.upload', $driver->id) }}"
                                                    method="POST" enctype="multipart/form-data" class="m-0">
                                                    @csrf
                                                    <input type="hidden" name="tab" value="documents">
                                                    <input type="hidden" name="type" value="{{ $typeValue }}">
                                                    <input type="file" name="file" class="d-none"
                                                        accept=".pdf,image/*" onchange="this.form.submit()">
                                                    @if ($doc)
                                                        @can('driver.document_replace')
                                                        <button type="button"
                                                            class="btn btn-primary btn-sm d-inline-flex align-items-center"
                                                            onclick="this.previousElementSibling.click()">
                                                            <i class="{{ $buttonIcon }} me-2"></i> {{ $buttonLabel }}
                                                        </button>
                                                        @endcan
                                                    @else
                                                        @can('driver.document_upload')
                                                        <button type="button"
                                                            class="btn btn-primary btn-sm d-inline-flex align-items-center"
                                                            onclick="this.previousElementSibling.click()">
                                                            <i class="{{ $buttonIcon }} me-2"></i> {{ $buttonLabel }}
                                                        </button>
                                                        @endcan
                                                    @endif

                                                    @if ($doc)
                                                        @can('driver.document_view')
                                                        <a href="{{ asset('storage/' . $doc->file_path) }}"
                                                            target="_blank" class="btn btn-light btn-sm border">View</a>
                                                        @endcan
                                                    @endif
                                                </form>
                                                @if ($doc)
                                                    <div class="btn-group">
                                                        <button type="button"
                                                            class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false" aria-label="More actions">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            @if ($isPending)
                                                                @can('driver.document_approve')
                                                                <form
                                                                    action="{{ url('/driver/docs/' . $doc->id . '/approve') }}"
                                                                    method="POST" class="px-3 py-1">
                                                                    @csrf
                                                                    <input type="hidden" name="tab"
                                                                        value="documents">
                                                                    <input type="hidden" name="status"
                                                                        value="approved">
                                                                    <button type="submit"
                                                                        class="dropdown-item p-0">Approve</button>
                                                                </form>
                                                                @endcan
                                                            @endif
                                                            @if ($isPending || $isApproved)
                                                                @can('driver.document_reject')
                                                                <form
                                                                    action="{{ url('/driver/docs/' . $doc->id . '/approve') }}"
                                                                    method="POST" class="px-3 py-1">
                                                                    @csrf
                                                                    <input type="hidden" name="tab"
                                                                        value="documents">
                                                                    <input type="hidden" name="status"
                                                                        value="rejected">
                                                                    <button type="submit"
                                                                        class="dropdown-item p-0">Reject</button>
                                                                </form>
                                                                @endcan
                                                            @endif
                                                            <div class="dropdown-divider"></div>
                                                            @can('driver.document_delete')
                                                            <button type="button" class="dropdown-item text-danger"
                                                                data-toggle="modal" data-target="#confirmDeleteDocModal"
                                                                data-doc-id="{{ $doc->id }}">
                                                                Delete
                                                            </button>
                                                            @endcan
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Booking List (Driver's assigned bookings) --}}
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="text-muted mb-0">Bookings</h6>
                            <div class="input-group" style="max-width: 280px;">
                                <input type="text" id="driverBookingIdSearch" class="form-control"
                                    placeholder="Search by Booking ID">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <div id="driverBookingCount" class="text-muted small" aria-live="polite"></div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0" id="driverBookingListTable">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Service Type</th>
                                        <th>Trip Type</th>
                                        <th>Payment Status</th>
                                        <th class="text-end">Actual Fare</th>
                                        <th>Feedback</th>
                                        <th>Date/Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(($bookings ?? []) as $b)
                                        @php
                                            $id = $b->id;
                                            $padded3 = sprintf('%03d', $id);
                                            $padded6 = str_pad($id, 6, '0', STR_PAD_LEFT);
                                            $ps = strtolower($b->payment_status ?? '');
                                            $svc = strtolower($b->service_type ?? '');
                                            $trip = strtolower($b->trip_type ?? '');
                                            $dtPretty = optional($b->created_at)->format('d M Y, h:i A');
                                            $dtIso = optional($b->created_at)->format('Y-m-d H:i');
                                            $searchBlob = trim(
                                                "#{$id} {$id} bk{$id} bk{$padded3} bk {$padded3} #{$padded6} {$svc} {$trip} {$ps} {$dtPretty} {$dtIso} " .
                                                    strtolower($b->feedback ?? ''),
                                            );
                                        @endphp
                                        <tr class="booking-row" data-payment="{{ $ps }}"
                                            data-search="{{ $searchBlob }}">
                                            <td class="booking-id">#{{ $id }}</td>
                                            <td>{{ $b->service_type ?? '-' }}</td>
                                            <td>{{ $b->trip_type ?? '-' }}</td>
                                            <td>
                                                <span
                                                    class="badge {{ $ps === 'paid' ? 'bg-success' : ($ps === 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">{{ ucfirst($b->payment_status ?? 'N/A') }}</span>
                                            </td>
                                            <td class="text-end">
                                                {{ $b->actual_fare !== null ? number_format($b->actual_fare, 2) : '-' }}
                                            </td>
                                            <td class="text-truncate" style="max-width: 220px;"
                                                title="{{ $b->feedback }}">
                                                {{ $b->feedback ? \Illuminate\Support\Str::limit($b->feedback, 40) : '-' }}
                                            </td>
                                            <td>{{ $dtPretty }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No bookings found for this
                                                driver.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Documents tab responsive tweaks */
        .doc-row {
            gap: 12px;
        }

        .doc-actions>* {
            margin-right: 8px;
        }

        .doc-actions>*:last-child {
            margin-right: 0;
        }

        @media (max-width: 991.98px) {

            /* md breakpoint */
            .doc-actions {
                width: 100%;
                justify-content: flex-start;
            }
        }

        @media (max-width: 575.98px) {

            /* sm breakpoint */
            .doc-icon {
                width: 36px !important;
                height: 36px !important;
                border-radius: 8px !important;
            }

            .doc-row .fw-semibold {
                font-size: 1rem !important;
            }

            .doc-actions .btn,
            .doc-actions .badge,
            .doc-actions a {
                font-size: 0.8rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function() {
            // Auto-submit avatar upload
            const changePhoto = document.getElementById('changePhoto');
            const avatarForm = document.getElementById('avatarForm');
            if (changePhoto && avatarForm) {
                changePhoto.addEventListener('change', function() {
                    if (this.files && this.files[0]) avatarForm.submit();
                });
            }
            // Activate tab based on ?tab= query param
            const params = new URLSearchParams(window.location.search);
                                const activeTab = params.get('tab');
            if (activeTab) {
                const tabMap = {
                                        personal: '#personalTab',
                                        profile: '#personalTab', // backwards compatibility
                                        driving: '#drivingTab',
                                        documents: '#documentsTab'
                                    };
                const target = tabMap[activeTab];
                if (target) {
                    // Bootstrap 4 tab switch via jQuery if available
                    const $btn = document.querySelector(`[data-target="${target}"]`);
                    if ($btn) {
                        $($btn).tab('show');
                    }
                }
            }

            // Sync hidden tab inputs (e.g., avatar form) with current active tab
            function setActiveTabOnForms(tab) {
                const input = document.getElementById('avatarActiveTab');
                if (input) input.value = tab;
            }
            // Initialize with URL param or default 'personal'
            setActiveTabOnForms(activeTab || 'personal');

            // Update URL when switching tabs to persist across refresh/submit
            const tabButtons = document.querySelectorAll('#driverProfileTabs [data-toggle="tab"]');
            tabButtons.forEach(btn => {
                btn.addEventListener('shown.bs.tab', function(e) {
                    const target = e.target.getAttribute('data-target');
                    const map = {
                        '#personalTab': 'personal',
                        '#drivingTab': 'driving',
                        '#documentsTab': 'documents'
                    };
                    const tab = map[target] || 'personal';
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', tab);
                    window.history.replaceState({}, '', url.toString());

                    // Update hidden tab inputs when user switches tabs
                    setActiveTabOnForms(tab);
                });
            });

            // Personal tab edit toggle
            const editPersonalBtn = document.getElementById('editPersonalBtn');
            const cancelPersonalBtn = document.getElementById('cancelEditPersonalBtn');
            const personalViewEl = document.getElementById('driverPersonalView');
            const personalEditEl = document.getElementById('driverPersonalEdit');
            if (editPersonalBtn && personalViewEl && personalEditEl) {
                editPersonalBtn.addEventListener('click', function() {
                    personalViewEl.classList.add('d-none');
                    personalEditEl.classList.remove('d-none');
                });
            }
            if (cancelPersonalBtn && personalViewEl && personalEditEl) {
                cancelPersonalBtn.addEventListener('click', function() {
                    personalEditEl.classList.add('d-none');
                    personalViewEl.classList.remove('d-none');
                });
            }

            // Driving tab edit toggle
            const editDrivingBtn = document.getElementById('editDrivingBtn');
            const cancelDrivingBtn = document.getElementById('cancelEditDrivingBtn');
            const drivingViewEl = document.getElementById('driverDrivingView');
            const drivingEditEl = document.getElementById('driverDrivingEdit');
            if (editDrivingBtn && drivingViewEl && drivingEditEl) {
                editDrivingBtn.addEventListener('click', function() {
                    drivingViewEl.classList.add('d-none');
                    drivingEditEl.classList.remove('d-none');
                });
            }
            if (cancelDrivingBtn && drivingViewEl && drivingEditEl) {
                cancelDrivingBtn.addEventListener('click', function() {
                    drivingEditEl.classList.add('d-none');
                    drivingViewEl.classList.remove('d-none');
                });
            }
        })();
    </script>
@endpush

@push('scripts')
    <script>
        (function() {
            // Filter Booking List by ID and row content (driver view)
            const bookingIdSearch = document.getElementById('driverBookingIdSearch');
            const bookingTable = document.getElementById('driverBookingListTable');
            if (bookingIdSearch && bookingTable) {
                const rows = Array.from(bookingTable.querySelectorAll('tbody tr.booking-row'));
                const countEl = document.getElementById('driverBookingCount');
                const apply = () => {
                    const q = (bookingIdSearch.value || '').toLowerCase().trim();
                    let visible = 0;
                    rows.forEach(row => {
                        const hay = (row.dataset.search || '').toLowerCase().replace(/\s+/g, ' ').trim();
                        const show = !q || hay.indexOf(q) !== -1;
                        row.classList.toggle('d-none', !show);
                        if (show) visible++;
                    });
                    if (countEl) countEl.textContent = rows.length ? `Showing ${visible} of ${rows.length}` : '';
                };
                bookingIdSearch.addEventListener('input', apply);
                bookingIdSearch.addEventListener('keyup', apply);
                apply();
            }

            const $modal = $('#confirmDeleteDocModal');
            if ($modal.length) {
                $modal.on('show.bs.modal', function(event) {
                    const button = $(event.relatedTarget);
                    const docId = button.data('doc-id');
                    const form = document.getElementById('deleteDocForm');
                    if (form && docId) {
                        form.action =
                            "{{ route('admin.drivers.documents.delete', ['id' => $driver->id, 'docId' => 'DOC_ID']) }}"
                            .replace('DOC_ID', docId);
                    }
                });
            }
        })();
    </script>
@endpush

<!-- Delete Document confirmation modal with password -->
<div class="modal fade" id="confirmDeleteDocModal" tabindex="-1" role="dialog"
    aria-labelledby="confirmDeleteDocLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteDocLabel">Confirm Document Deletion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="deleteDocForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p>Please enter your password to confirm deleting this document.</p>
                    <input type="password" name="password" class="form-control" placeholder="Your password"
                        required>
                    <input type="hidden" name="tab" value="documents">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
