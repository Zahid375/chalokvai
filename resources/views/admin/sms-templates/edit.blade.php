@extends('admin.layouts.main')

@section('title', 'Edit SMS Template')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Edit SMS Template</h1>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Template Details</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.sms-templates.update', $smsTemplate->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="name">Template Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $smsTemplate->name }}"
                                readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="slug">Slug (Unique identifier)</label>
                            <input type="text" class="form-control" id="slug" name="slug" value="{{ $smsTemplate->slug }}"
                                readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="content">Message Content</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content"
                            rows="5" required>{{ old('content', $smsTemplate->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if (!empty($availableTags))
                        <div class="alert alert-info">
                            <strong>Available Tags:</strong>
                            <p class="mb-0">
                                @foreach ($availableTags as $tag)
                                    <code class="mr-2 cursor-pointer copy-tag"
                                        onclick="copyToClipboard('{{ $tag }}')">{{ $tag }}</code>
                                @endforeach
                            </p>
                            <small class="text-muted d-block mt-2">Click on a tag to copy it.</small>
                        </div>

                        <script>
                            function copyToClipboard(text) {
                                navigator.clipboard.writeText(text).then(function () {
                                    // Optional: Show a toast or tooltip
                                    alert('Copied: ' + text);
                                }, function (err) {
                                    console.error('Async: Could not copy text: ', err);
                                });
                            }
                        </script>
                    @endif

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update Template</button>
                        <a href="{{ route('admin.sms-templates.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection