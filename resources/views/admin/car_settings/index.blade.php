@extends('admin.layouts.main')

@section('title', 'Car Settings')

@section('content')
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-3 mb-md-4">
            <div>
                <h2 class="booking-heading mb-1">Car Settings</h2>
                <div class="booking-subheading text-muted">Manage car categories and cars</div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-5">
                <div class="card shadow-sm mb-4">
                    <div class="card-header">Add / Update Category</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.car-settings.categories.store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Transmission</label>
                                <select name="transmission" class="form-control">
                                    <option value="manual" selected>Manual</option>
                                    <option value="automatic">Automatic</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Optional"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Display Order</label>
                                <input type="number" name="display_order" class="form-control" min="0"
                                    value="0">
                            </div>
                            <div class="form-check mb-3">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" id="cat_active"
                                    value="1" checked>
                                <label class="form-check-label" for="cat_active">Active</label>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Category</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header">Categories</div>
                    <div class="card-body">
                        @if ($categories->isEmpty())
                            <div class="text-muted">No categories yet.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped align-middle">
                                    <thead>
                                        <tr>
                                            <th>Transmission</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categories as $cat)
                                            <tr>
                                                <td class="text-muted">{{ ucfirst($cat->transmission) }}</td>
                                                <td>{{ $cat->name }}</td>
                                                <td class="text-muted">
                                                    {{ \Illuminate\Support\Str::limit($cat->description, 120) }}</td>
                                                <td>
                                                    <span
                                                        class="badge {{ $cat->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $cat->is_active ? 'Active' : 'Inactive' }}</span>
                                                </td>
                                                <td>
                                                    <form method="POST"
                                                        action="{{ route('admin.car-settings.categories.toggle', $cat) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="btn btn-sm {{ $cat->is_active ? 'btn-outline-success' : 'btn-outline-secondary' }}"
                                                            title="Toggle status">
                                                            @if ($cat->is_active)
                                                                <i class="fas fa-toggle-on text-success"></i>
                                                            @else
                                                                <i class="fas fa-toggle-off text-secondary"></i>
                                                            @endif
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
