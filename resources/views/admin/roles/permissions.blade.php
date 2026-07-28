@extends('admin.layouts.main')

@section('title', 'Manage Permissions')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
            <div>
                <h2 class="mb-1 text-gray-900 font-weight-bold" style="font-size: 1.5rem;">Permissions</h2>
                <div class="text-muted small">
                    Manage permissions for role: <span class="font-weight-bold text-primary">{{ $role->name }}</span>
                </div>
            </div>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary shadow-sm px-4 py-2"
                style="border-radius:12px; font-weight:600;">
                <i class="fas fa-arrow-left mr-2"></i> Back to Roles
            </a>
        </div>

        <form action="{{ route('admin.roles.permissions.update', $role->id) }}" method="POST">
            @csrf

            @if($groupedPermissions->isEmpty())
                <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                    <div class="card-body py-5 text-center text-muted">
                        <i class="fas fa-lock-open fa-3x mb-3 text-gray-300"></i>
                        <p>No permissions found in the system. Please run seeders.</p>
                    </div>
                </div>
            @else
                <div class="d-flex justify-content-end mb-3">
                    <button type="submit" class="btn btn-primary shadow-sm px-5 py-2"
                        style="border-radius: 10px; font-weight: 600;">
                        <i class="fas fa-save mr-2"></i> Save Changes
                    </button>
                </div>

                <div class="row">
                    @foreach($groupedPermissions as $group => $permissions)
                        <div class="col-12 mb-4">
                            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                                <div class="card-header bg-white py-3 border-bottom-0 d-flex align-items-center justify-content-between"
                                    style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                                    <h6 class="m-0 font-weight-bold text-primary text-uppercase">{{ ucfirst($group) }} Permissions
                                    </h6>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input select-all-group"
                                            id="select_all_{{ $group }}" data-group="{{ $group }}">
                                        <label class="custom-control-label small font-weight-bold"
                                            for="select_all_{{ $group }}">Select All</label>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="row">
                                        @foreach($permissions as $permission)
                                            <div class="col-md-3 col-sm-6 mb-3">
                                                <div class="custom-control custom-checkbox h-100 p-3 bg-light rounded hover-effect"
                                                    style="transition: all 0.2s;">
                                                    <input type="checkbox"
                                                        class="custom-control-input permission-checkbox group-{{ $group }}"
                                                        id="perm_{{ $permission->id }}" name="permissions[]"
                                                        value="{{ $permission->name }}" {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                    <label
                                                        class="custom-control-label w-100 text-dark cursor-pointer d-flex align-items-center"
                                                        for="perm_{{ $permission->id }}" style="cursor: pointer;">
                                                        <span
                                                            class="small font-weight-600">{{ ucwords(str_replace('_', ' ', str_replace($group . '.', '', $permission->name))) }}</span>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end mt-4 mb-5">
                    <button type="submit" class="btn btn-primary shadow-sm px-5 py-2"
                        style="border-radius: 10px; font-weight: 600;">
                        <i class="fas fa-save mr-2"></i> Save Changes
                    </button>
                </div>
            @endif
        </form>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Handle "Select All" for groups
                const selectAllCheckboxes = document.querySelectorAll('.select-all-group');

                selectAllCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function () {
                        const group = this.dataset.group;
                        const inputs = document.querySelectorAll(`.group-${group}`);
                        inputs.forEach(input => input.checked = this.checked);
                    });
                });

                // Optional: Update "Select All" state if all items manually checked
                // This can be added for better UX
            });
        </script>
        <style>
            .hover-effect:hover {
                background-color: #e2e6ea !important;
            }
        </style>
    @endpush
@endsection