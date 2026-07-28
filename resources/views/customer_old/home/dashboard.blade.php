@extends('customer.layouts.master')

@section('content')
    <div id="tab-1" class="tab-panel active">
        @include('customer.home.home_page')
    </div>
    <div id="tab-2" class="tab-panel">
        @include('customer.bookings.list')
    </div>
    <div id="tab-3" class="tab-panel">
        @include('customer.profile.tab')
    </div>
@endsection


