<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class BackfillUserConstraints extends Command
{
    protected $signature = 'users:backfill-constraints {--apply : Apply fixes instead of dry-run}';
    protected $description = 'Backfill users to satisfy per-role unique constraints for phone and email';

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $this->info(($apply ? 'Applying' : 'Dry-run for') . ' backfill of user constraints...');

        $totalFixed = 0;

        // Duplicates by (role, phone, phone_country)
        $phoneDupes = DB::table('users')
            ->select('role', 'phone', 'phone_country', DB::raw('COUNT(*) as c'))
            ->whereNotNull('phone')
            ->groupBy('role', 'phone', 'phone_country')
            ->having('c', '>', 1)
            ->get();

        foreach ($phoneDupes as $dup) {
            $this->warn("Duplicate phone group: role={$dup->role} phone={$dup->phone} country={$dup->phone_country} count={$dup->c}");
            $users = User::where('role', $dup->role)
                ->where('phone', $dup->phone)
                ->where('phone_country', $dup->phone_country)
                ->orderByDesc(DB::raw("(status = 'active')"))
                ->orderByDesc('updated_at')
                ->get();

            $keep = $users->first();
            foreach ($users->slice(1) as $u) {
                $totalFixed++;
                if ($apply) {
                    $u->phone = null; // break uniqueness safely; keep record
                    $u->save();
                }
                $this->line(" - " . ($apply ? 'nulled phone for' : 'would null phone for') . " user #{$u->id} ({$u->role})");
            }
            $this->line(" -> keeping user #{$keep->id}");
        }

        // Duplicates by (role, email)
        $emailDupes = DB::table('users')
            ->select('role', 'email', DB::raw('COUNT(*) as c'))
            ->whereNotNull('email')
            ->groupBy('role', 'email')
            ->having('c', '>', 1)
            ->get();

        foreach ($emailDupes as $dup) {
            $this->warn("Duplicate email group: role={$dup->role} email={$dup->email} count={$dup->c}");
            $users = User::where('role', $dup->role)
                ->where('email', $dup->email)
                ->orderByDesc(DB::raw("(status = 'active')"))
                ->orderByDesc('updated_at')
                ->get();

            $keep = $users->first();
            $idx = 1;
            foreach ($users->slice(1) as $u) {
                $totalFixed++;
                if ($apply) {
                    // Prefer nulling email to avoid accidental email collisions
                    $u->email = null;
                    $u->save();
                }
                $this->line(" - " . ($apply ? 'nulled email for' : 'would null email for') . " user #{$u->id} ({$u->role})");
                $idx++;
            }
            $this->line(" -> keeping user #{$keep->id}");
        }

        $this->info(($apply ? 'Updated' : 'Would update') . " {$totalFixed} user records.");
        return Command::SUCCESS;
    }
}
