@extends('admin.layouts.main')

@section('title', 'SMS Templates')

@section('content')
    @can('sms_template.view')
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">SMS Templates</h1>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Templates List</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="templatesTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Content</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($templates as $index => $template)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $template->name }}</td>
                                        <td><code>{{ $template->slug }}</code></td>
                                        <td>{{ Str::limit($template->content, 50) }}</td>
                                        <td>
                                            <div class="d-flex">
                                                @can('sms_template.edit')
                                                    <a href="{{ route('admin.sms-templates.edit', $template->id) }}"
                                                        class="btn btn-sm btn-primary mr-2">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No templates found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="container-fluid">
            <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
        </div>
    @endcan
@endsection