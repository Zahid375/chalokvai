@extends('admin.layouts.main')

@section('content')
    @can('roles.view')
    <div class="container-fluid" style="padding: 20px;">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Manage Users</h1>
                <p class="text-muted small mb-0">Create and manage staff/admin accounts</p>
            </div>
            @can('roles.create')
                <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#createUserModal"
                    style="border-radius: 8px; font-weight: 600;">
                    <i class="fas fa-plus mr-1"></i> Create User
                </button>
            @endcan
        </div>

        <!-- User List Tiles -->
        <div class="row">
            @if($users->isEmpty())
                <div class="col-12 text-center py-5">
                    <i class="fas fa-users fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">No users found. Create one to get started.</p>
                </div>
            @else
                @foreach($users as $user)
                    <div class="col-12 mb-1">
                        <div class="card border-0 shadow-sm user-tile" style="border-radius: 12px; transition: transform 0.2s;">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <!-- Left: Info -->
                                <div class="d-flex align-items-center">
                                    <div class="icon-circle mr-3 d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px; background: #e0f2fe; color: #0284c7; border-radius: 50%;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 font-weight-bold text-dark">{{ $user->name }}</h6>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>

                                <!-- Right: Role & Actions -->
                                <div class="d-flex align-items-center">
                                    @php $roleName = $user->getRoleNames()->first(); @endphp
                                    @if($roleName)
                                        <div class="mr-4 text-right d-none d-md-block">
                                            <span class="badge badge-primary px-2 py-1" style="font-weight: 500; font-size: 0.75rem;">
                                                {{ $roleName }}
                                            </span>
                                        </div>
                                    @endif

                                    <!-- Assign Role Action -->
                                    @can('roles.edit')
                                        <button class="btn btn-sm btn-outline-info shadow-sm py-1 px-3 mr-2" data-toggle="modal"
                                            data-target="#assignRoleModal-{{ $user->id }}" style="border-radius: 8px;">
                                            <i class="fas fa-key"></i>
                                        </button>
                                    @endcan

                                    <!-- Edit Action -->
                                    @can('roles.edit')
                                        <button class="btn btn-sm btn-outline-primary shadow-sm py-1 px-3 mr-2" data-toggle="modal"
                                            data-target="#editUserModal-{{ $user->id }}" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    @endcan

                                    <!-- Delete Action -->
                                    @if(auth()->id() !== $user->id)
                                        @can('roles.delete')
                                            <button class="btn btn-sm btn-outline-danger shadow-sm py-1 px-3" 
                                                data-toggle="modal" data-target="#deleteUserModal-{{ $user->id }}"
                                                style="border-radius: 8px;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endcan
                                    @else
                                        <span class="text-muted small italic mr-2">Current User</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        </div>
                        
                        <!-- Edit User Modal -->
                        <div class="modal fade" id="editUserModal-{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                    <div class="modal-header border-bottom-0 pb-0">
                                        <h5 class="modal-title font-weight-bold">Edit User</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label class="small font-weight-bold text-muted">Name</label>
                                                <input type="text" name="name" class="form-control rounded-lg" value="{{ $user->name }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold text-muted">Email</label>
                                                <input type="email" name="email" class="form-control rounded-lg" value="{{ $user->email }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold text-muted">Password (Leave blank to keep)</label>
                                                <input type="password" name="password" class="form-control rounded-lg" minlength="8" placeholder="********">
                                            </div>

                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                                            <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px;">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>

                        <!-- Assign Role Modal -->
                        <div class="modal fade" id="assignRoleModal-{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                    <div class="modal-header border-bottom-0 pb-0">
                                        <h5 class="modal-title font-weight-bold">Assign Role</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.users.assign-role', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label class="small font-weight-bold text-muted">Select Role</label>
                                                <select name="role" class="form-control rounded-lg" required>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                            {{ $role->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                                            <button type="submit" class="btn btn-info px-4" style="border-radius: 8px;">Assign Role</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Delete User Modal -->
                        <div class="modal fade" id="deleteUserModal-{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                    <div class="modal-header border-bottom-0 pb-0">
                                        <h5 class="modal-title font-weight-bold text-danger">Delete User</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-body">
                                            <p class="text-muted">Are you sure you want to delete <strong>{{ $user->name }}</strong>? This action cannot be undone.</p>
                                            <div class="form-group">
                                                <label class="small font-weight-bold text-muted">Confirm Your Password</label>
                                                <input type="password" name="password" class="form-control rounded-lg" required placeholder="Enter your password to confirm">
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                                            <button type="submit" class="btn btn-danger px-4" style="border-radius: 8px;">Delete User</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title font-weight-bold">Create New User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Name</label>
                            <input type="text" name="name" class="form-control rounded-lg" required
                                placeholder="e.g. John Doe">
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Email</label>
                            <input type="email" name="email" class="form-control rounded-lg" required
                                placeholder="name@example.com">
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Password</label>
                            <input type="password" name="password" class="form-control rounded-lg" required minlength="8"
                                placeholder="********">
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-lg" required minlength="8"
                                placeholder="********">
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light" data-dismiss="modal"
                            style="border-radius: 8px;">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px;">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .user-tile:hover {
            transform: translateY(-2px);
        }
    </style>
    @else
    <div class="container-fluid">
        <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
    </div>
    @endcan
@endsection