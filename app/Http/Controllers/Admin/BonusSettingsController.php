<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BonusRule;
use Illuminate\Support\Facades\Schema;

class BonusSettingsController extends Controller
{
    public function index()
    {
        if (!Schema::hasTable('bonus_rules')) {
            // Table not present (migrations not run) — return empty set and inform admin
            $rules = collect([]);
            return view('admin.settings.bonus', compact('rules'))->with('warning', 'Database table `bonus_rules` not found. Run migrations to enable rule management.');
        }

        $rules = BonusRule::orderByDesc('id')->get();
        return view('admin.settings.bonus', compact('rules'));
    }

    public function store(Request $request)
    {
        if (!Schema::hasTable('bonus_rules')) {
            return redirect()->route('admin.bonus-settings.index')->with('error', 'bonus_rules table not found. Run migrations.');
        }
        $baseRules = [
            'name' => 'required|string|max:191',
            'type' => 'required|in:trips_count,avg_rating,min_earning',
            'threshold' => 'required|numeric|min:0',
            'reward_type' => 'required|in:fixed,percentage',
            'reward_amount' => 'required|numeric|min:0',
            'active' => 'nullable|in:0,1',
            'description' => 'nullable|string',
            'expires_at' => 'nullable|date',
        ];

        // conditional rules: avg_rating should require number_of_rides; others require period_days
        if ($request->input('type') === 'avg_rating') {
            $baseRules['number_of_rides'] = 'required|integer|min:1';
        } else {
            $baseRules['period_days'] = 'required|integer|min:1';
        }

        $data = $request->validate($baseRules);

        $data['active'] = isset($data['active']) ? (bool)$data['active'] : true;
        // If creating activated and no activated_at provided, set activated_at to now
        if ($data['active'] && empty($data['expires_at'])) {
            // no-op for expires_at; activation set below
        }
        if ($data['active']) {
            $data['activated_at'] = now()->toDateTimeString();
        } else {
            $data['activated_at'] = null;
        }
        // ensure unused columns are nullified
        if ($data['type'] === 'avg_rating') {
            $data['period_days'] = null;
        } else {
            $data['number_of_rides'] = null;
        }

        // Normalize expires_at to DB timestamp if provided
        if (!empty($data['expires_at'])) {
            $data['expires_at'] = \Carbon\Carbon::parse($data['expires_at'])->toDateTimeString();
        }

        BonusRule::create($data);

        return redirect()->route('admin.bonus-settings.index')->with('success', 'Bonus rule created.');
    }

    public function update(Request $request, BonusRule $bonusRule)
    {
        if (!Schema::hasTable('bonus_rules')) {
            return redirect()->route('admin.bonus-settings.index')->with('error', 'bonus_rules table not found. Run migrations.');
        }
        $baseRules = [
            'name' => 'required|string|max:191',
            'type' => 'required|in:trips_count,avg_rating,min_earning',
            'threshold' => 'required|numeric|min:0',
            'reward_type' => 'required|in:fixed,percentage',
            'reward_amount' => 'required|numeric|min:0',
            'active' => 'nullable|in:0,1',
            'description' => 'nullable|string',
            'expires_at' => 'nullable|date',
        ];

        if ($request->input('type') === 'avg_rating') {
            $baseRules['number_of_rides'] = 'required|integer|min:1';
        } else {
            $baseRules['period_days'] = 'required|integer|min:1';
        }

        $data = $request->validate($baseRules);

        $wasActive = (bool)$bonusRule->active;
        $data['active'] = isset($data['active']) ? (bool)$data['active'] : false;
        if ($data['type'] === 'avg_rating') {
            $data['period_days'] = null;
        } else {
            $data['number_of_rides'] = null;
        }

        // handle activation timestamp: when switching from inactive -> active, set activated_at now.
        if (!$wasActive && $data['active']) {
            $data['activated_at'] = now()->toDateTimeString();
        } elseif (!$data['active']) {
            $data['activated_at'] = null;
        }

        if (!empty($data['expires_at'])) {
            $data['expires_at'] = \Carbon\Carbon::parse($data['expires_at'])->toDateTimeString();
        }
        $bonusRule->update($data);

        return redirect()->route('admin.bonus-settings.index')->with('success', 'Bonus rule updated.');
    }

    public function destroy(BonusRule $bonusRule)
    {
        if (!Schema::hasTable('bonus_rules')) {
            return redirect()->route('admin.bonus-settings.index')->with('error', 'bonus_rules table not found. Run migrations.');
        }
        $bonusRule->delete();
        return redirect()->route('admin.bonus-settings.index')->with('success', 'Bonus rule deleted.');
    }
}
