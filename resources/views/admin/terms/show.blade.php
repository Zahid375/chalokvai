@extends('admin.layouts.main')

@section('title', $term->title)

@section('content')
    <div class="container-fluid">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="h3 mb-0 text-gray-800">{{ $term->title }}</h1>
                <div class="text-muted">Terms & Conditions preview</div>
            </div>
            <div>
                <a href="{{ route('admin.terms.index') }}" class="btn btn-secondary">Back to Terms</a>
                @if($term->status !== 'active')
                    <form method="POST" action="{{ route('admin.terms.activate', $term) }}" style="display:inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-primary">Activate</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="term-content" style="min-height:300px">{!! $term->content !!}</div>
            </div>
        </div>

    </div>
@endsection
