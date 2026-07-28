<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the customer's tickets.
     */
    public function index()
    {
        $user = Auth::user();
        
        $tickets = Ticket::with(['driver', 'booking'])
            ->where('created_by', $user->id)
            ->latest('id')
            ->get();
            
        return view('customer.tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new ticket, pre-filled with a booking if provided.
     */
    public function create(Request $request)
    {
        $booking = null;

        if ($request->has('booking_id')) {
            $booking = Booking::with('driver')->find($request->booking_id);
            
            // Ensure the booking belongs to this customer
            if ($booking && (int)$booking->user_id !== (int)Auth::id()) {
                abort(403, 'UNAUTHORIZED ACCESS TO THIS BOOKING.');
            }
        }

        return view('customer.tickets.create', compact('booking'));
    }

    /**
     * Store a newly created ticket in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'details' => 'nullable|string',
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        $ticketData = [
            'subject' => $validated['subject'],
            'details' => $validated['details'],
            'priority' => 'Medium', // Default priority for customer tickets
            'status' => 'Open',
            'created_by' => Auth::id(),
        ];

        // If a booking is associated, attach booking and driver details
        if (!empty($validated['booking_id'])) {
            $booking = Booking::find($validated['booking_id']);
            
            // Ensure security
            if ($booking && (int)$booking->user_id === (int)Auth::id()) {
                $ticketData['booking_id'] = $booking->id;
                $ticketData['driver_id'] = $booking->driver_id;
            }
        }

        Ticket::create($ticketData);

        return redirect()->route('customer.tickets.index')->with('success', 'Support ticket submitted successfully. We will review it shortly.');
    }
}
