@extends('admin.layouts.main')

@section('title', 'Verify OTP')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">OTP Verification</h6>
                    </div>
                    <div class="card-body">
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <form method="POST" action="{{ route('admin.bookings.verify-otp.post') }}">
                            @csrf
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ $phone ?? old('phone') }}" readonly>
                            </div>
                            <div class="form-group">
                                <label>OTP Code</label>
                                <input type="text" name="otp_code" class="form-control" maxlength="6" required>
                                @error('otp_code')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Verify</button>
                            <a href="{{ route('admin.bookings.create') }}" class="btn btn-link">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
