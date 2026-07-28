@extends('layouts.app')

@section('title', isset($term) ? $term->title : 'Terms')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-body">
                        @if(isset($term) && $term)
                            <h1 class="h3 mb-3">{{ $term->title }}</h1>
                            <div class="mb-4 text-muted">Published: {{ $term->created_at->toDateString() }}</div>
                            <div class="terms-content">{!! $term->content !!}</div>
                        @else
                            {{-- No term found for this URL; render empty page per requirement --}}
                            <h1 class="h3 mb-3">&nbsp;</h1>
                            <div class="terms-content">{!! '' !!}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
