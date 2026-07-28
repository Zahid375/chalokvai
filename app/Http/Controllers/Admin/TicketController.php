<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('tickets.view');
        
        $tickets = Ticket::with(['assignedUser', 'creator'])->latest('id')->get();
        // Get assignable users (admins, not customers/drivers)
        $assignableUsers = User::with('roles')->whereNotIn('role', ['customer', 'driver'])->get();

        return view('admin.crm.tickets.index', compact('tickets', 'assignableUsers'));
    }

    public function create()
    {
        $this->authorize('tickets.create');
        
        $assignableUsers = User::with('roles')->whereNotIn('role', ['customer', 'driver'])->get();
        $customers = User::where('role', 'customer')->get();
        $drivers = User::where('role', 'driver')->orderBy('name')->get();
        return view('admin.crm.tickets.create', compact('assignableUsers', 'customers', 'drivers'));
    }

    public function store(Request $request)
    {
        $this->authorize('tickets.create');

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'details' => 'nullable|string',
            'priority' => 'required|in:Critical,High,Medium,Low',
            'status' => 'required|in:Cancelled,Closed,In Progress,Open,Pending,Resolved',
            'assigned_to' => 'nullable|exists:users,id',
            'created_by' => 'nullable|exists:users,id',
            'driver_id' => 'nullable|exists:users,id',
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        if (empty($validated['created_by'])) {
            $validated['created_by'] = Auth::id();
        }

        Ticket::create($validated);

        return redirect()->route('admin.crm.tickets.index')->with('success', 'Ticket created successfully.');
    }

    public function edit(Ticket $ticket)
    {
        $this->authorize('tickets.edit');
        
        $assignableUsers = User::with('roles')->whereNotIn('role', ['customer', 'driver'])->get();
        $customers = User::where('role', 'customer')->get();
        $drivers = User::where('role', 'driver')->orderBy('name')->get();
        return view('admin.crm.tickets.edit', compact('ticket', 'assignableUsers', 'customers', 'drivers'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $this->authorize('tickets.edit');

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'details' => 'nullable|string',
            'priority' => 'required|in:Critical,High,Medium,Low',
            'status' => 'required|in:Cancelled,Closed,In Progress,Open,Pending,Resolved',
            'assigned_to' => 'nullable|exists:users,id',
            'created_by' => 'nullable|exists:users,id',
            'driver_id' => 'nullable|exists:users,id',
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        $ticket->update($validated);

        return redirect()->route('admin.crm.tickets.index')->with('success', 'Ticket updated successfully.');
    }

    public function destroy(Ticket $ticket)
    {
        $this->authorize('tickets.delete');
        $ticket->delete();

        return redirect()->route('admin.crm.tickets.index')->with('success', 'Ticket deleted successfully.');
    }

    // Inline Update Methods

    public function updatePriority(Request $request, Ticket $ticket)
    {
        $this->authorize('tickets.change_priority');

        $validated = $request->validate([
            'priority' => 'required|in:Critical,High,Medium,Low',
        ]);

        $ticket->update(['priority' => $validated['priority']]);

        return response()->json(['success' => true, 'message' => 'Priority updated successfully.']);
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $this->authorize('tickets.change_status');

        $validated = $request->validate([
            'status' => 'required|in:Cancelled,Closed,In Progress,Open,Pending,Resolved',
        ]);

        $ticket->update(['status' => $validated['status']]);

        return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
    }

    public function updateAssignee(Request $request, Ticket $ticket)
    {
        $this->authorize('tickets.assign');

        $validated = $request->validate([
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $ticket->update(['assigned_to' => $validated['assigned_to']]);

        return response()->json(['success' => true, 'message' => 'Assignee updated successfully.']);
    }
}
