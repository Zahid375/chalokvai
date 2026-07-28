@extends('admin.layouts.main')

@section('title', 'User Roles')

@section('content')
    @can('roles.view')
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
                <div>
                    <h2 class="mb-1 text-gray-900 font-weight-bold" style="font-size: 1.5rem;">User Roles</h2>
                    <div class="text-muted small">Manage access control and user permissions</div>
                </div>
                @can('roles.create')
                    <button type="button" class="btn btn-primary shadow-sm d-flex align-items-center px-4 py-2" data-toggle="modal"
                        data-target="#createRoleModal" style="border-radius:12px; font-weight:600;">
                        <i class="fas fa-plus mr-2"></i> Create Role
                    </button>
                @endcan
            </div>

            <!-- Roles List Tiles -->
            <div class="roles-list">
                @forelse($roles as $role)
                    <div class="card shadow-sm border-0 mb-2" style="border-radius: 12px; transition: transform 0.2s;">
                        <div class="card-body py-3 px-4">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                                <!-- Left: Icon & Info -->
                                <div class="d-flex align-items-center mb-2 mb-md-0">
                                    <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center mr-3"
                                        style="width: 40px; height: 40px; min-width: 40px;">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 font-weight-bold text-gray-900">{{ $role->name }}</h6>
                                        <p class="mb-0 text-muted" style="font-size: 0.85rem;">
                                            {{ $role->description ?? 'No description.' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Right: Meta & Actions -->
                                <div class="d-flex flex-column flex-md-row align-items-md-center text-md-right mt-1 mt-md-0 gap-2">
                                    <div class="mr-md-3 mb-2 mb-md-0 d-flex align-items-center">
                                        <span class="badge bg-light text-dark border px-2 py-1 rounded-pill mr-2">
                                            {{ $role->guard_name }}
                                        </span>
                                        <div class="text-xs text-muted">
                                            {{ $role->created_at ? $role->created_at->format('M d, Y') : '-' }}
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        @can('roles.manage_permissions')
                                            <a href="{{ route('admin.roles.permissions', $role->id) }}"
                                                class="btn btn-sm btn-outline-primary shadow-sm py-1 px-3 mr-2"
                                                style="border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                                                <i class="fas fa-key mr-1"></i> Permissions
                                            </a>
                                        @endcan
                                        @can('roles.delete')
                                            <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure? Permissions will be revoked if no users are assigned.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm py-1 px-3"
                                                    style="border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card shadow-sm border-0" style="border-radius: 12px;">
                        <div class="card-body py-5 text-center">
                            <div class="d-flex flex-column align-items-center justify-content-center opacity-50">
                                <i class="fas fa-user-shield fa-3x mb-3 text-secondary"></i>
                                <h6 class="text-secondary font-weight-bold">No Roles Found</h6>
                                <p class="small text-muted mb-0">Create a new role to get started.</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Create Role Modal -->
            <div class="modal fade" id="createRoleModal" tabindex="-1" role="dialog" aria-labelledby="createRoleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                        <form action="{{ route('admin.roles.store') }}" method="POST">
                            @csrf
                            <div class="modal-header border-bottom-0 pt-4 px-4 pb-0">
                                <h5 class="modal-title font-weight-bold text-gray-900" id="createRoleModalLabel">Create New Role
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body px-4 pt-3 pb-4">
                                <p class="text-muted small mb-3">Add a new user role to the system.</p>
                                <div class="form-group mb-0">
                                    <label for="roleName" class="small text-uppercase font-weight-bold text-muted">Role Name
                                        <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control bg-light border-0" id="roleName" name="name" required
                                        placeholder="e.g. Supervisor" style="border-radius: 8px; height: 45px;">
                                    @error('name')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group mb-0 mt-3">
                                    <label for="roleDescription"
                                        class="small text-uppercase font-weight-bold text-muted">Description</label>
                                    <textarea class="form-control bg-light border-0" id="roleDescription" name="description"
                                        placeholder="Brief description of the role..." rows="2"
                                        style="border-radius: 8px;"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-top-0 px-4 pb-4">
                                <button type="button" class="btn btn-light font-weight-bold" data-dismiss="modal"
                                    style="border-radius: 8px;">Cancel</button>
                                <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm"
                                    style="border-radius: 8px;">Create Role</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    @else
            <div class="container-fluid">
                <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
            </div>
        @endcan
@endsection