@extends('admin.layouts.main')

@section('title', 'Edit Ticket')

@section('content')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Ticket: {{ $ticket->ticket_no }}</h1>
            <a href="{{ route('admin.crm.tickets.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Tickets
            </a>
        </div>

        <!-- Edit Ticket Form -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ticket Details</h6>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.crm.tickets.update', $ticket->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Subject -->
                        <div class="col-md-12 mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" name="subject" id="subject"
                                class="form-control @error('subject') is-invalid @enderror"
                                value="{{ old('subject', $ticket->subject) }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Details -->
                        <div class="col-md-12 mb-3">
                            <label for="details" class="form-label">Details</label>
                            <textarea name="details" id="details" rows="5" class="form-control @error('details') is-invalid @enderror">{{ old('details', $ticket->details) }}</textarea>
                            @error('details')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Priority -->
                        <div class="col-md-4 mb-3">
                            <label for="priority" class="form-label">Priority</label>
                            <select name="priority" id="priority"
                                class="form-control @error('priority') is-invalid @enderror" required>
                                <option value="Critical"
                                    {{ old('priority', $ticket->priority) == 'Critical' ? 'selected' : '' }}>Critical
                                </option>
                                <option value="High" {{ old('priority', $ticket->priority) == 'High' ? 'selected' : '' }}>
                                    High</option>
                                <option value="Medium"
                                    {{ old('priority', $ticket->priority) == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="Low" {{ old('priority', $ticket->priority) == 'Low' ? 'selected' : '' }}>
                                    Low</option>
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror"
                                required>
                                <option value="Open" {{ old('status', $ticket->status) == 'Open' ? 'selected' : '' }}>
                                    Open</option>
                                <option value="In Progress"
                                    {{ old('status', $ticket->status) == 'In Progress' ? 'selected' : '' }}>In Progress
                                </option>
                                <option value="Pending"
                                    {{ old('status', $ticket->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Resolved"
                                    {{ old('status', $ticket->status) == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="Closed" {{ old('status', $ticket->status) == 'Closed' ? 'selected' : '' }}>
                                    Closed</option>
                                <option value="Cancelled"
                                    {{ old('status', $ticket->status) == 'Cancelled' ? 'selected' : '' }}>Cancelled
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Assign To -->
                        <div class="col-md-4 mb-3">
                            <label for="assigned_to" class="form-label">Assign To</label>
                            <select name="assigned_to" id="assigned_to"
                                class="form-control @error('assigned_to') is-invalid @enderror">
                                <option value="">-- Unassigned --</option>
                                @foreach ($assignableUsers as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('assigned_to', $ticket->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Customer (Created By) -->
                        <div class="col-md-4 mb-3">
                            <label for="created_by" class="form-label">Customer (Reporter)</label>
                            <select name="created_by" id="created_by"
                                class="form-control @error('created_by') is-invalid @enderror">
                                <option value="">-- Select Customer --</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('created_by', $ticket->created_by) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->phone }})
                                    </option>
                                @endforeach
                            </select>
                            @error('created_by')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Driver -->
                        <div class="col-md-4 mb-3">
                            <label for="driver_id" class="form-label">Related Driver</label>
                            <select name="driver_id" id="driver_id"
                                class="form-control @error('driver_id') is-invalid @enderror">
                                <option value="">-- Select Driver --</option>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}"
                                        {{ old('driver_id', $ticket->driver_id) == $driver->id ? 'selected' : '' }}>
                                        {{ $driver->name }} ({{ $driver->phone }})
                                    </option>
                                @endforeach
                            </select>
                            @error('driver_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Booking ID -->
                        <div class="col-md-4 mb-3">
                            <label for="booking_id" class="form-label">Booking ID</label>
                            <input type="number" name="booking_id" id="booking_id"
                                class="form-control @error('booking_id') is-invalid @enderror"
                                value="{{ old('booking_id', $ticket->booking_id) }}" placeholder="e.g. 1024">
                            @error('booking_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="text-right mt-3">
                        <button type="submit" class="btn btn-primary">Update Ticket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
