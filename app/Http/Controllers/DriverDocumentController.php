<?php

namespace App\Http\Controllers;

use App\Models\DriverDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverDocumentController extends Controller
{
    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        if (! $user || ! $user->isAdmin()) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized'], 403);
        }

        $doc = DriverDocument::findOrFail($id);
        $doc->status = $request->input('status', 'approved');
        $doc->admin_notes = $request->input('admin_notes');
        $doc->save();

        // Always redirect back to the admin driver page with the selected tab preserved
        $tab = $request->input('tab', 'documents');
        return redirect()
            ->route('admin.drivers.show', ['id' => $doc->driver_id, 'tab' => $tab])
            ->with('success', 'Document status updated successfully');
    }
}
