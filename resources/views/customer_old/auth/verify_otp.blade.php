@extends('customer.layouts.master')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6">
            <div class="card p-4">
                <h3 class="mb-3">Verify OTP</h3>
                <form method="GET" action="{{ route('customer.verify-otp.post') }}">
                    <input type="hidden" name="phone" value="{{ $phone ?? '' }}">
                    <div class="mb-3">
                        <label class="form-label">Enter OTP</label>
                        <input type="text" name="otp_code" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Verify</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


