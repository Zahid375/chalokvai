@extends('customer.layouts.main')

@section('title', 'Report Issue')

@section('headerTitle', 'Report Issue')
@section('headerSubtitle', 'Let us know how we can help')

@section('header-actions')
    <a href="{{ route('customer.tickets.index') }}" class="btn btn-outline" style="display:inline-block;text-decoration:none;">
        <i class="fas fa-list" style="margin-right:6px;"></i> My Tickets
    </a>
@endsection

@section('content')
    <div class="row custom-margin" style="max-width:800px; padding: 20px 0; margin-left: auto; margin-right: auto;">
        <div class="col-12 custom-padding">

            @if (session('error'))
                <div class="alert alert-danger" style="margin-bottom:1.5rem; border-radius:10px;">{{ session('error') }}</div>
            @endif

            <div
                style="background:#fff;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.05);border:1px solid rgba(0,0,0,0.05);padding:24px;">
                <form action="{{ route('customer.tickets.store') }}" method="POST">
                    @csrf

                    @if ($booking)
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                        <div
                            style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px; margin-bottom:20px;">
                            <h4 style="font-size:0.95rem; margin:0 0 10px; color:#475569;">Reporting an issue with:</h4>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <div>
                                    <span style="font-weight:700; color:#0f172a; display:block;">Booking
                                        #{{ $booking->id }}</span>
                                    <span style="font-size:0.85rem; color:#64748b;">
                                        {{ $booking->pickup_time ? \Carbon\Carbon::parse($booking->pickup_time)->format('M d, Y') : $booking->created_at->format('M d, Y') }}
                                    </span>
                                </div>
                                @if ($booking->driver)
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        @php
                                            $hasAvatar = false;
                                            if ($booking->driver->avatar) {
                                                if (str_starts_with($booking->driver->avatar, 'http')) {
                                                    $hasAvatar = true;
                                                } elseif (file_exists(public_path($booking->driver->avatar))) {
                                                    $hasAvatar = true;
                                                }
                                            }
                                        @endphp
                                        @if ($hasAvatar)
                                            <img src="{{ str_starts_with($booking->driver->avatar, 'http') ? $booking->driver->avatar : asset($booking->driver->avatar) }}"
                                                alt="Driver"
                                                style="width:32px; height:32px; border-radius:50%; object-fit:cover; border:1px solid #cbd5e1;">
                                        @else
                                            @php
                                                $words = explode(' ', trim($booking->driver->name));
                                                $initials = strtoupper(
                                                    substr($words[0], 0, 1) .
                                                        (isset($words[1]) ? substr($words[1], 0, 1) : ''),
                                                );
                                            @endphp
                                            <div
                                                style="width:32px; height:32px; border-radius:50%; background:#e2e8f0; color:#475569; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:12px; border:1px solid #cbd5e1;">
                                                {{ $initials }}
                                            </div>
                                        @endif
                                        <div style="display:flex; flex-direction:column; align-items:flex-end;">
                                            <span style="font-size:0.8rem; color:#64748b; line-height:1;">Driver</span>
                                            <span
                                                style="font-weight:600; font-size:0.9rem; color:#0f172a;">{{ $booking->driver->name }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="form-group" style="margin-bottom:20px;">
                        <label for="subject"
                            style="font-weight:600; color:#1e293b; margin-bottom:8px; display:block;">Subject <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="subject" id="subject"
                            placeholder="E.g., Overcharged for the trip, Driver was late, Lost item"
                            value="{{ old('subject') }}" required
                            style="border-radius:8px; padding:12px 16px; border:1px solid #cbd5e1; box-shadow:none;">
                        @error('subject')
                            <span class="text-danger"
                                style="font-size:0.85rem; margin-top:4px; display:block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom:24px;">
                        <label for="details"
                            style="font-weight:600; color:#1e293b; margin-bottom:8px; display:block;">Details</label>
                        <textarea class="form-control" name="details" id="details" rows="5"
                            placeholder="Please describe your issue in detail..."
                            style="border-radius:8px; padding:12px 16px; border:1px solid #cbd5e1; box-shadow:none;">{{ old('details') }}</textarea>
                        @error('details')
                            <span class="text-danger"
                                style="font-size:0.85rem; margin-top:4px; display:block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display:flex; gap:12px; justify-content:flex-end;">
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline"
                            style="border-radius:8px; padding:10px 20px; font-weight:600;">Cancel</a>
                        <button type="submit" class="btn btn-primary"
                            style="border-radius:8px; padding:10px 24px; font-weight:600;">
                            <i class="fas fa-paper-plane" style="margin-right:6px;"></i> Submit Issue
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
