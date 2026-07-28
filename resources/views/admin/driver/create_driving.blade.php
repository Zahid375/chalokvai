@extends('admin.layouts.main')

@section('title', 'Add Driver — Driving Info')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Add Driving Information</h1>
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ url('/admin/drivers/' . $driver->id . '/profile') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tab" value="driving">
                    <input type="hidden" name="next" value="documents">

                    <div class="row gx-2">
                        <div class="col-12 col-md-6 mb-2">
                            <label for="drivers_license" class="form-label small">Driving licence number <span
                                    style="color:#dc2626">*</span></label>
                            <input id="drivers_license" type="text" name="drivers_license"
                                class="form-control form-control-sm @error('drivers_license') is-invalid @enderror"
                                value="{{ old('drivers_license', $profile->drivers_license ?? '') }}" required>
                            @error('drivers_license') <div class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="drivers_license_expiry" class="form-label small">Driving licence expiry <span
                                    style="color:#dc2626">*</span></label>
                            <input id="drivers_license_expiry" type="date" name="drivers_license_expiry"
                                class="form-control form-control-sm @error('drivers_license_expiry') is-invalid @enderror"
                                value="{{ old('drivers_license_expiry', optional($profile->drivers_license_expiry)->format('Y-m-d') ?? '') }}"
                                required>
                            @error('drivers_license_expiry') <div class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="driving_state_id" class="form-label small">Driving location (state) <span
                                    style="color:#dc2626">*</span></label>
                            <select id="driving_state_id" name="driving_state_id"
                                class="form-control form-control-sm @error('driving_state_id') is-invalid @enderror">
                                <option value="">Select driving state</option>
                                @foreach($drivingStates as $s)
                                    <option value="{{ $s->id }}" @if(old('driving_state_id', $selectedDrivingStateId) == $s->id)
                                    selected @endif>{{ $s->name }}</option>
                                @endforeach
                            </select>
                            @error('driving_state_id') <div class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 mt-3">
                            <h5 class="h6 mb-2">Reference Information</h5>
                        </div>

                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label small">Reference 1 <span style="color:#dc2626">*</span></label>
                            <div class="mb-1">
                                <label for="reference1_name" class="form-label xsmall">Name <span
                                        style="color:#dc2626">*</span></label>
                                <input id="reference1_name" type="text" name="reference1_name"
                                    class="form-control form-control-sm mb-1 @error('reference1_name') is-invalid @enderror"
                                    placeholder="Name"
                                    value="{{ old('reference1_name', $references->where('reference_number', 1)->first()->name ?? '') }}">
                            </div>
                            <div class="mb-1">
                                <label for="reference1_relation" class="form-label xsmall">Relation <span
                                        style="color:#dc2626">*</span></label>
                                <input id="reference1_relation" type="text" name="reference1_relation"
                                    class="form-control form-control-sm mb-1 @error('reference1_relation') is-invalid @enderror"
                                    placeholder="Relation"
                                    value="{{ old('reference1_relation', $references->where('reference_number', 1)->first()->relation ?? '') }}">
                            </div>
                            <div>
                                <label for="reference1_contact" class="form-label xsmall">Contact <span
                                        style="color:#dc2626">*</span></label>
                                <input id="reference1_contact" type="text" name="reference1_contact"
                                    class="form-control form-control-sm @error('reference1_contact') is-invalid @enderror"
                                    placeholder="Contact number"
                                    value="{{ old('reference1_contact', $references->where('reference_number', 1)->first()->contact_number ?? '') }}">
                            </div>
                            @if($errors->has('reference1_name') || $errors->has('reference1_relation') || $errors->has('reference1_contact'))
                                <div class="field-error" style="color:#dc2626; font-size: 12px; margin-top:4px;">Please complete
                                    Reference 1 details.</div>
                            @endif
                        </div>

                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label small">Reference 2 <span
                                    style="color:#6b7280">(Optional)</span></label>
                            <div class="mb-1">
                                <label for="reference2_name" class="form-label xsmall">Name</label>
                                <input id="reference2_name" type="text" name="reference2_name"
                                    class="form-control form-control-sm mb-1 @error('reference2_name') is-invalid @enderror"
                                    placeholder="Name"
                                    value="{{ old('reference2_name', $references->where('reference_number', 2)->first()->name ?? '') }}">
                            </div>
                            <div class="mb-1">
                                <label for="reference2_relation" class="form-label xsmall">Relation</label>
                                <input id="reference2_relation" type="text" name="reference2_relation"
                                    class="form-control form-control-sm mb-1 @error('reference2_relation') is-invalid @enderror"
                                    placeholder="Relation"
                                    value="{{ old('reference2_relation', $references->where('reference_number', 2)->first()->relation ?? '') }}">
                            </div>
                            <div>
                                <label for="reference2_contact" class="form-label xsmall">Contact</label>
                                <input id="reference2_contact" type="text" name="reference2_contact"
                                    class="form-control form-control-sm @error('reference2_contact') is-invalid @enderror"
                                    placeholder="Contact number"
                                    value="{{ old('reference2_contact', $references->where('reference_number', 2)->first()->contact_number ?? '') }}">
                            </div>
                            @if($errors->has('reference2_name') || $errors->has('reference2_relation') || $errors->has('reference2_contact'))
                                <div class="field-error" style="color:#dc2626; font-size: 12px; margin-top:4px;">Please complete
                                    Reference 2 details correctly.</div>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex justify-content-between gap-2 mt-2">
                        <a href="{{ route('admin.drivers.create', [], false) }}"
                            class="btn btn-sm btn-outline-secondary">Back</a>
                        <button type="submit" class="btn btn-sm btn-primary">Save & Continue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection