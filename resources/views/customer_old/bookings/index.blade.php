@extends('customer.layouts.master')

@php
    $headerTitle = 'My Bookings';
    $headerSubtitle = 'Manage all your bookings';
    $hideSidebar = true;
    $hideBack = true;
@endphp

@section('header-actions')
    <a href="/booking" class="btn btn-primary">+ New Booking</a>
@endsection

@section('content')
    @include('customer.bookings.list')
@endsection


