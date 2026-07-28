@extends('admin.layouts.main')

@section('title', 'Add Driver — Documents')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Upload Documents</h1>
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ url('/admin/drivers/' . $driver->id . '/create-documents') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row gx-2">
                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label small">Profile picture</label>
                            <input type="file" name="profile_picture" class="form-control form-control-sm @error('profile_picture') is-invalid @enderror">
                            @error('profile_picture') <div class="field-error" style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label small">Driver's license file</label>
                            <input type="file" name="license_file" class="form-control form-control-sm @error('license_file') is-invalid @enderror">
                            @error('license_file') <div class="field-error" style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label small">National ID file</label>
                            <input type="file" name="nid_file" class="form-control form-control-sm @error('nid_file') is-invalid @enderror">
                            @error('nid_file') <div class="field-error" style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label small">Proof of address</label>
                            <input type="file" name="address_file" class="form-control form-control-sm @error('address_file') is-invalid @enderror">
                            @error('address_file') <div class="field-error" style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between gap-2 mt-2">
                        <a href="{{ route('admin.drivers.create.driving', ['driver' => $driver->id]) }}"
                            class="btn btn-sm btn-outline-secondary">Back</a>
                        <button type="submit" class="btn btn-sm btn-success">Upload & Finish</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection