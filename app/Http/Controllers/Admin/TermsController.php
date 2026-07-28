<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Term;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class TermsController extends Controller
{
    /**
     * Display the Terms & Conditions management page.
     */
    public function index()
    {
        // server-side filtering by title and status
        $query = Term::query();

        // We will render all terms client-side using DataTables; remove server-side filters and pagination
        $terms = $query->orderBy('created_at', 'desc')->get();

        $availablePolicyTypes = $this->computeAvailablePolicyTypes();
        $policySlugs = $this->policySlugs();

        return view('admin.terms.index', compact('terms', 'availablePolicyTypes', 'policySlugs'));
    }

    /**
     * Show the form to create terms & conditions.
     */
    public function create()
    {
        $policyTypes = $this->policyTypes();
        $policyAvailability = $this->policyAvailability();
        return view('admin.terms.create', compact('policyTypes', 'policyAvailability'));
    }

    /**
     * Store the submitted terms content.
     */
    public function store(\Illuminate\Http\Request $request)
    {
        // Debug: log request parsing and PHP limits to diagnose empty content issues
        $incomingContent = $request->input('content', '');
        $rawBody = $request->getContent();
        $serverContentLength = isset($_SERVER['CONTENT_LENGTH']) ? $_SERVER['CONTENT_LENGTH'] : null;
        Log::info('Admin Terms store called; incoming content length (parsed): ' . strlen($incomingContent));
        Log::info('Admin Terms store called; raw body length: ' . strlen($rawBody));
        Log::info('Admin Terms store called; SERVER CONTENT_LENGTH: ' . $serverContentLength);
        Log::info('Admin Terms store called; request all keys: ' . json_encode(array_keys($request->all())));
        Log::info('PHP post_max_size: ' . ini_get('post_max_size') . ', upload_max_filesize: ' . ini_get('upload_max_filesize') . ', memory_limit: ' . ini_get('memory_limit'));

        // Treat HTML-only empty content (e.g., <p><br></p>) as empty, but accept content that contains images
        $plain = trim(strip_tags($incomingContent));
        $hasImage = preg_match('/<img\s+[^>]*src=["\']?([^"\' >]+)/i', $incomingContent);
        if ($plain === '' && !$hasImage) {
            Log::warning('Terms content appears empty after stripping tags and contains no <img>; raw length: ' . strlen($incomingContent));
            return redirect()->back()->withInput()->withErrors(['content' => 'Content appears empty — please ensure you have entered text or images and clicked Save.']);
        }

        $policies = array_keys($this->policyTypes());
        $data = $request->validate([
            'policy_type' => ['required', 'string', 'in:' . implode(',', $policies)],
            'content' => 'required|string',
            'user_type' => 'nullable|in:customer,driver'
        ]);
        // Newly created terms should be inactive by default
        try {
            // enforce at-most-one-per (policy_type,user_type)
            $policy = $data['policy_type'];
            $userType = $data['user_type'] ?? 'customer';

            // check if the same (policy,user) already exists
            if (Term::where('policy_type', $policy)->where('user_type', $userType)->exists()) {
                return redirect()->back()->withInput()->withErrors(['policy_type' => 'A ' . ucfirst($userType) . ' policy already exists for this policy type.']);
            }

            // check overall count for policy (should be at most 2)
            $count = Term::where('policy_type', $policy)->distinct('user_type')->count();
            if ($count >= 2) {
                return redirect()->back()->withInput()->withErrors(['policy_type' => 'Both Customer and Driver policies already exist for this policy type.']);
            }

            $term = Term::create([
                'title' => $this->policyTypes()[$policy],
                'content' => $data['content'],
                'status' => 'inactive',
                'user_type' => $userType,
                'policy_type' => $policy,
            ]);

            // also save a copy to storage for quick retrieval if needed
            try {
                Storage::disk('local')->put("terms/term_{$term->id}.html", $data['content']);
            }
            catch (\Exception $e) {
                Log::warning('Failed to write terms storage copy: ' . $e->getMessage());
                return redirect()->route('admin.terms.index')->with('warning', 'Term saved but failed to write storage copy.');
            }

            return redirect()->route('admin.terms.index')->with('success', 'Terms & Conditions saved.');
        }
        catch (QueryException $e) {
            Log::error('Failed to create Term (QueryException): ' . $e->getMessage());
            // handle unique constraint race
            return redirect()->back()->withInput()->withErrors(['policy_type' => 'Failed to save term — a similar policy already exists.']);
        }
        catch (\Exception $e) {
            Log::error('Failed to create Term: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to save term: ' . $e->getMessage());
        }
    }

    /**
     * Activate a term and deactivate others so only one is active at a time.
     */
    public function activate(Term $term)
    {
        // Allow multiple terms to be active simultaneously.
        $term->status = 'active';
        $term->save();

        // persist a storage copy for this term (useful when serving active terms)
        try {
            Storage::disk('local')->put("terms/term_{$term->id}.html", $term->content);
        }
        catch (\Exception $e) {
            Log::warning('Failed to write terms storage copy on activate: ' . $e->getMessage());
        }

        return redirect()->route('admin.terms.index')->with('success', 'Term activated. Multiple terms may be active simultaneously now.');
    }

    /**
     * Show edit form for a term.
     */
    public function edit(Term $term)
    {
        $policyTypes = $this->policyTypes();
        $policyAvailability = $this->policyAvailability();
        return view('admin.terms.create', compact('term', 'policyTypes', 'policyAvailability'));
    }

    /**
     * Update an existing term.
     */
    public function update(Request $request, Term $term)
    {
        $policies = array_keys($this->policyTypes());
        $data = $request->validate([
            'policy_type' => ['required', 'string', 'in:' . implode(',', $policies)],
            'content' => 'required|string',
            'user_type' => 'nullable|in:customer,driver'
        ]);

        try {
            // If policy_type or user_type changed, ensure we don't collide
            $newPolicy = $data['policy_type'];
            $newUser = $data['user_type'] ?? $term->user_type;
            if (($newPolicy !== $term->policy_type) || ($newUser !== $term->user_type)) {
                if (Term::where('policy_type', $newPolicy)->where('user_type', $newUser)->where('id', '!=', $term->id)->exists()) {
                    return redirect()->back()->withInput()->withErrors(['policy_type' => 'A policy of that type for the selected audience already exists.']);
                }
            }

            $term->update([
                'title' => $this->policyTypes()[$newPolicy],
                'content' => $data['content'],
                'user_type' => $newUser,
                'policy_type' => $newPolicy,
            ]);

            // update storage copy
            try {
                Storage::disk('local')->put("terms/term_{$term->id}.html", $data['content']);
            }
            catch (\Exception $e) {
                Log::warning('Failed to write terms storage copy on update: ' . $e->getMessage());
            }

            return redirect()->route('admin.terms.index')->with('success', 'Term updated.');
        }
        catch (QueryException $e) {
            Log::error('Failed to update Term (QueryException): ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['policy_type' => 'Failed to update — a conflicting policy exists.']);
        }
        catch (\Exception $e) {
            Log::error('Failed to update Term: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to update term: ' . $e->getMessage());
        }
    }

    /**
     * Update status of a term (active/inactive/draft) without affecting others.
     */
    public function updateStatus(Request $request, Term $term)
    {
        $data = $request->validate([
            'status' => 'required|in:active,inactive,draft'
        ]);

        $term->status = $data['status'];
        $term->save();

        // update storage copy for active terms
        if ($data['status'] === 'active') {
            try {
                Storage::disk('local')->put("terms/term_{$term->id}.html", $term->content);
            }
            catch (\Exception $e) {
                Log::warning('Failed to write terms storage copy on status update: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.terms.index')->with('success', 'Term status updated.');
    }

    /**
     * Delete a term.
     */
    public function destroy(Term $term)
    {
        try {
            $term->delete();
            // remove storage copy if present
            try {
                Storage::disk('local')->delete("terms/term_{$term->id}.html");
            }
            catch (\Exception $e) {
            }
            return redirect()->route('admin.terms.index')->with('success', 'Term deleted.');
        }
        catch (\Exception $e) {
            Log::error('Failed to delete Term: ' . $e->getMessage());
            return redirect()->route('admin.terms.index')->with('error', 'Failed to delete term: ' . $e->getMessage());
        }
    }

    /**
     * Display a single term with full formatting.
     */
    public function show(Term $term)
    {
        return view('admin.terms.show', compact('term'));
    }

    /**
     * Return mapping of policy keys to labels
     */
    public function policyTypes()
    {
        return [
            'terms_and_conditions' => 'Terms & Condition',
            'privacy_policy' => 'Privacy Policy',
            'payment_policy' => 'Payment Policy',
            'cancellation_policy' => 'Cancellation Policy',
            'liability_policy' => 'Liability Policy',
            'refund_policy' => 'Refund Policy',
        ];
    }

    /**
     * Compute available policy types that do not yet have both audiences.
     * If $excludeTerm is provided (editing), allow its policy to be considered available.
     */
    protected function computeAvailablePolicyTypes(?Term $excludeTerm = null)
    {
        $policies = $this->policyTypes();
        $counts = Term::select('policy_type', DB::raw('COUNT(DISTINCT user_type) as users'))->groupBy('policy_type')->pluck('users', 'policy_type')->toArray();

        $available = [];
        foreach ($policies as $key => $label) {
            $count = isset($counts[$key]) ? intval($counts[$key]) : 0;
            // if editing and the excludeTerm belongs to this policy, subtract one if necessary
            if ($excludeTerm && $excludeTerm->policy_type === $key) {
                // leave it available so the edit form can show current value
                $available[$key] = $label;
                continue;
            }
            if ($count < 2) {
                $available[$key] = $label;
            }
        }

        return $available;
    }

    /**
     * Return availability map per policy for customer/driver presence.
     * Example: ['terms_and_conditions' => ['customer' => true, 'driver' => false], ...]
     */
    public function policyAvailability()
    {
        $policies = $this->policyTypes();
        $rows = Term::select('policy_type', 'user_type')->whereNotNull('policy_type')->get();
        $group = [];
        foreach ($rows as $r) {
            if (!isset($group[$r->policy_type])) {
                $group[$r->policy_type] = ['customer' => false, 'driver' => false];
            }
            if ($r->user_type === 'customer')
                $group[$r->policy_type]['customer'] = true;
            if ($r->user_type === 'driver')
                $group[$r->policy_type]['driver'] = true;
        }

        $avail = [];
        foreach ($policies as $key => $label) {
            $avail[$key] = $group[$key] ?? ['customer' => false, 'driver' => false];
        }

        return $avail;
    }

    /**
     * Mapping of policy keys to URL slugs (used for public URLs)
     */
    public function policySlugs()
    {
        return [
            'terms_and_conditions' => 'terms-conditions',
            'privacy_policy' => 'privacy-policy',
            'payment_policy' => 'payment-policy',
            'cancellation_policy' => 'cancellation-policy',
            'liability_policy' => 'liability-policy',
            'refund_policy' => 'refund-policy',
        ];
    }

    protected function slugToPolicy($slug)
    {
        $map = array_flip($this->policySlugs());
        return $map[$slug] ?? null;
    }

    /**
     * Public-facing view for a specific role and policy slug (no auth).
     * Role is 'customer' or 'driver', slug is one of the policy slugs.
     */
    public function publicByPolicy($role, $slug)
    {
        $policy = $this->slugToPolicy($slug);
        if (!$policy) {
            // Unknown policy - show empty page
            return view('admin.terms.public', ['term' => null]);
        }

        $term = Term::where('policy_type', $policy)->where('user_type', $role)->latest()->first();
        return view('admin.terms.public', compact('term'));
    }

    /**
     * Public-facing view of a term by slug (no auth).
     */
    public function publicShow($slug)
    {
        // Find term by slugified title (best-effort). Fall back to id if slug is numeric.
        $term = null;
        if (is_numeric($slug)) {
            $term = Term::find($slug);
        }

        if (!$term) {
            $all = Term::all();
            foreach ($all as $t) {
                if (\Illuminate\Support\Str::slug($t->title) === $slug) {
                    $term = $t;
                    break;
                }
            }
        }

        if (!$term) {
            abort(404);
        }

        return view('admin.terms.public', compact('term'));
    }
}