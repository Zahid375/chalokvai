@extends('customer.layouts.main')

@section('hideBottomTabs')@endsection

@section('headerLeft')
    <a href="{{ url()->previous() }}" aria-label="Back" style="display:inline-flex;align-items:center;color:inherit;text-decoration:none;">
        <!-- simple left chevron icon -->
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </a>
@endsection

@section('header-actions')@endsection

@section('content')
<style>
    /* Hide logo and title so header only shows back icon for this page */
    .app-header .header-logo, .app-header .header-title { display: none !important; }
</style>

<div style="max-width:520px;margin:40px auto;padding:20px;border:1px solid #ddd;border-radius:6px;background:#fff;">
    <h3>bKash Sandbox (Simulated)</h3>
    <p>Merchant: <strong>{{ config('app.name') }}</strong></p>
    <p>Booking: <strong>#{{ $booking->id }}</strong></p>
    <p>Amount: <strong>{{ number_format($amount,2) }} BDT</strong></p>

    <form method="POST" action="{{ route('customer.payment.bkash.simulate.pay', ['id' => $booking->id]) }}">
        @csrf
        <button type="submit" class="btn btn-primary btn-block">Pay with bKash (Simulate)</button>
    </form>

    <p style="margin-top:12px;color:#666;font-size:13px;">This is a local simulated checkout page used when the bKash sandbox credentials don't return a remote checkout URL. In production, users should be redirected to bKash's checkout URL.</p>
</div>
@endsection
