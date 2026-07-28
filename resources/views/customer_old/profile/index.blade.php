@extends('customer.layouts.master')

@php
    $headerTitle = 'Profile';
    $headerSubtitle = '';
endphp

@section('content')
    @include('customer.profile.page')
@endsection


