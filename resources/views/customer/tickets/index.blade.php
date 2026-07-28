@extends('customer.layouts.main')

@section('title', 'My Tickets')

@section('headerTitle', 'Support Tickets')
@section('headerSubtitle', 'Manage your issue history')

@section('header-actions')
    <a href="{{ route('customer.tickets.create') }}" class="btn btn-primary"
        style="display:inline-block;text-decoration:none;">
        <i class="fas fa-plus" style="margin-right:6px;"></i> Open Ticket
    </a>
@endsection

@section('content')
    <div class="row custom-margin" style="padding: 20px 0;">
        <div class="col-12 custom-padding">

            @if (session('success'))
                <div class="alert alert-success"
                    style="margin-bottom:1.5rem; border-radius:10px; background:#f0fdf4; color:#166534; border:1px solid #bbf7d0;">
                    <i class="fas fa-check-circle" style="margin-right:6px;"></i> {{ session('success') }}
                </div>
            @endif

            @if ($tickets->count() > 0)
                <div style="display:grid; gap:16px;">
                    @foreach ($tickets as $ticket)
                        <div
                            style="background:#fff;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.03);border:1px solid rgba(0,0,0,0.06);padding:20px; display:flex; flex-direction:column; gap:12px;">
                            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                                <div>
                                    <h3 style="margin:0 0 4px; font-size:1.1rem; font-weight:700; color:#0f172a;">
                                        {{ $ticket->subject }}</h3>
                                    <div
                                        style="display:flex; align-items:center; gap:8px; font-size:0.85rem; color:#64748b;">
                                        <span style="font-weight:600; color:#3b82f6;">{{ $ticket->ticket_no }}</span>
                                        <span>•</span>
                                        <span>{{ $ticket->created_at->format('M d, Y h:i A') }}</span>
                                    </div>
                                </div>

                                @php
                                    $statusColor = match ($ticket->status) {
                                        'Open' => 'warning',
                                        'In Progress' => 'primary',
                                        'Resolved', 'Closed' => 'success',
                                        'Pending' => 'info',
                                        'Cancelled' => 'danger',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span
                                    class="badge badge-soft-{{ $statusColor }} border border-{{ $statusColor }} text-{{ $statusColor }}"
                                    style="padding:4px 10px; border-radius:99px; font-weight:600;">
                                    {{ $ticket->status }}
                                </span>
                            </div>

                            @if ($ticket->booking)
                                <div
                                    style="background:#f8fafc; border-radius:8px; padding:10px 14px; display:inline-flex; align-items:center; gap:12px; width:fit-content; border:1px solid #f1f5f9;">
                                    <div style="font-size:0.85rem; font-weight:600; color:#475569;">
                                        <i class="fas fa-route" style="margin-right:4px;"></i> Booking
                                        #{{ $ticket->booking->id }}
                                    </div>
                                    @if ($ticket->driver)
                                        <div style="width:1px; height:12px; background:#cbd5e1;"></div>
                                        <div
                                            style="display:flex; align-items:center; gap:6px; font-size:0.85rem; color:#475569;">
                                            @php
                                                $hasAvatar = false;
                                                if ($ticket->driver->avatar) {
                                                    if (str_starts_with($ticket->driver->avatar, 'http')) {
                                                        $hasAvatar = true;
                                                    } elseif (file_exists(public_path($ticket->driver->avatar))) {
                                                        $hasAvatar = true;
                                                    }
                                                }
                                            @endphp
                                            @if ($hasAvatar)
                                                <img src="{{ str_starts_with($ticket->driver->avatar, 'http') ? $ticket->driver->avatar : asset($ticket->driver->avatar) }}"
                                                    alt="Driver"
                                                    style="width:20px; height:20px; border-radius:50%; object-fit:cover;">
                                            @else
                                                @php
                                                    $words = explode(' ', trim($ticket->driver->name));
                                                    $initials = strtoupper(
                                                        substr($words[0], 0, 1) .
                                                            (isset($words[1]) ? substr($words[1], 0, 1) : ''),
                                                    );
                                                @endphp
                                                <div
                                                    style="width:20px; height:20px; border-radius:50%; background:#e2e8f0; color:#475569; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:9px; border:1px solid #cbd5e1;">
                                                    {{ $initials }}
                                                </div>
                                            @endif
                                            <span>{{ $ticket->driver->name }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <p style="margin:0; font-size:0.95rem; color:#475569; line-height:1.5;">
                                {{ Str::limit($ticket->details, 120) }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state"
                    style="text-align:center; padding:60px 20px; background:#fff; border-radius:16px; border:1px dashed #cbd5e1;">
                    <div style="font-size:3rem; color:#94a3b8; margin-bottom:16px;">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <h3 style="margin:0 0 8px; font-size:1.25rem; font-weight:700; color:#0f172a;">No Support Tickets</h3>
                    <p style="margin:0 0 24px; color:#64748b;">You haven't reported any issues yet.</p>
                    <a href="{{ route('customer.tickets.create') }}" class="btn btn-primary" style="font-weight:600;">
                        <i class="fas fa-plus" style="margin-right:6px;"></i> Open a Ticket
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
