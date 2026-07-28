@extends('admin.layouts.main')

@section('title', 'Create SMS Template')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Create SMS Template</h1>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Template Details</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.sms-templates.store') }}" method="POST">
                    @csrf
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="name">Template Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="slug">Slug (Unique identifier)</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug"
                                name="slug" value="{{ old('slug') }}" required>
                            <small class="text-muted">Example: <code>booking_accepted</code></small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="content">Message Content</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content"
                            rows="5" required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Template</button>
                        <a href="{{ route('admin.sms-templates.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Simple slug generation
            $('#name').on('input', function () {
                if ($('#slug').val() == '' || $('#slug').attr('data-autogenerate') == 'true') {
                    let slug = $(this).val().toLowerCase().replace(/[^a-z0-9]/g, '_').replace(/_+/g, '_');
                    $('#slug').val(slug);
                    $('#slug').attr('data-autogenerate', 'true');
                }
            });

            $('#slug').on('input', function () {
                $(this).attr('data-autogenerate', 'false');
            });
        });
    </script>
@endpush