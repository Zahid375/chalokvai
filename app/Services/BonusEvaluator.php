<?php

namespace App\Services;

use App\Models\BonusRule;
use App\Models\Booking;
use App\Models\Rating;
use App\Models\DriverBonusProgress;
use App\Repositories\BonusRepository;
use Carbon\Carbon;

/**
 * Helper: robust date parsing to handle mixed formats written historically.
 */
if (! function_exists('parse_possible_datetime')) {
    function parse_possible_datetime($val) {
        if (empty($val)) return null;
        try {
            return Carbon::parse($val);
        } catch (\Throwable $_) {}
        // try common alternate formats
        $formats = ['d/m/Y H:i', 'd/m/Y H:i:s', 'd-m-Y H:i', 'Y-m-d H:i:s', 'Y-m-d'];
        foreach ($formats as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $val);
            if ($dt !== false) {
                return Carbon::instance($dt);
            }
        }
        return null;
    }
}

class BonusEvaluator
{
    protected $repo;

    public function __construct($repo = null)
    {
        $this->repo = $repo ?: new BonusRepository();
    }

    /**
     * Evaluate active, non-expired bonus rules for a given driver.
     *
     * @param \App\Models\User|int $driver User model or driver id
     * @return array List of bonus DTO objects
     */
    public function evaluateForDriver($driver)
    {
        $driverId = is_object($driver) ? ($driver->id ?? null) : $driver;
        $now = Carbon::now();

        $bonusRules = $this->repo->getActiveNonExpiredRules();

        $bonuses = [];

        // No precomputed windows here — evaluate each rule strictly against its activation window.
        // This ensures counts/percent are always computed from activity occurring AFTER activation.

        foreach ($bonusRules as $rule) {
            $title = $rule->name;
            $subtitle = $rule->description;
            $amount = $rule->reward_amount ?? 0;
            $target = (int)($rule->number_of_rides ?? (int)$rule->threshold);
            $current = 0;
            $tag = '';
            $expires_at = null;
            $ineligible = false;

            $periodDays = (int)($rule->period_days ?? 0);
            // Determine evaluation window (start/end) based on activation and period_days
            $activatedAt = !empty($rule->activated_at) ? parse_possible_datetime($rule->activated_at) : null;
            if ($periodDays > 0) {
                if ($activatedAt) {
                    $windowStart = $activatedAt;
                    // activatedAt may already be a Carbon instance; ensure we copy and add days.
                    if ($activatedAt instanceof Carbon) {
                        $windowEnd = $activatedAt->copy()->addDays($periodDays)->endOfDay();
                    } else {
                        $windowEnd = parse_possible_datetime($activatedAt)->addDays($periodDays)->endOfDay();
                    }
                } else {
                    $windowStart = Carbon::now()->subDays($periodDays)->startOfDay();
                    $windowEnd = Carbon::now();
                }
            } else {
                if ($activatedAt) {
                    $windowStart = $activatedAt;
                    $windowEnd = Carbon::now();
                } else {
                    $windowStart = null;
                    $windowEnd = null;
                }
            }
            $type = strtolower((string)($rule->type ?? 'ride_count'));
            // Handle earnings-based rules (min_earning) using the repository sum method
            if ($type === 'min_earning' || str_contains($type, 'min_earning')) {
                $targetAmount = floatval($rule->threshold ?? 0);
                $current = $this->repo->sumDriverEarningsBetween($driverId, $windowStart, $windowEnd);
                $target = $targetAmount;
            } elseif (str_contains($type, 'ride') || str_contains($type, 'trip') || !empty($rule->number_of_rides)) {
                // Count completed bookings in the computed window
                $cnt = $this->repo->countDriverCompletedBetween($driverId, $windowStart, $windowEnd);
                $current = min($cnt, $target ?: $cnt);
            } elseif (str_contains($type, 'rating') || (!empty($rule->threshold) && !empty($rule->number_of_rides))) {
                $needed = (int)($rule->number_of_rides ?? $target);
                $threshold = floatval($rule->threshold ?? 4.5);
                // Get recent ratings within window
                $ratings = $this->repo->getRecentRatingsBetween($driverId, $needed, $windowStart, $windowEnd)->slice(0, $needed)->map(fn($v) => floatval($v));
                $countRatings = $ratings->count();
                $avg = $countRatings ? $ratings->avg() : 0.0;
                // Only surface avg_rating rules when driver already meets threshold for the required number of rides.
                // If driver has enough ratings but average is below threshold, consider the driver ineligible and DO NOT show the rule.
                if ($countRatings >= $needed && $avg >= $threshold) {
                    $current = $needed;
                } else {
                    // driver does not meet the rating requirement — do not include this rule in the UI
                    continue;
                }
                $subtitle = $subtitle ?: "Keep average rating above {$threshold} for {$needed} rides";
            } else {
                $current = min($windowCount, $target ?: $windowCount);
            }

            // Prefer explicit rule expires_at column if present
            if (!empty($rule->expires_at)) {
                $expiresCarbon = parse_possible_datetime($rule->expires_at);
                if ($expiresCarbon) {
                    // human-friendly and DB-friendly representations
                    $expires_at = $expiresCarbon->format('d/m/Y H:i');
                    $expires_at_iso = $expiresCarbon->toIsoString();
                    $expires_at_db = $expiresCarbon->toDateTimeString();
                } else {
                    $expires_at = null;
                    $expires_at_iso = null;
                    $expires_at_db = null;
                }
                // compute hours left (signed) using timestamps to ensure correct sign
                $hoursLeft = ($expiresCarbon->getTimestamp() - Carbon::now()->getTimestamp()) / 3600;
                // Show 'Expires Soon' if within 72 hours (3 days) inclusive and not yet expired
                if ($hoursLeft >= 0 && $hoursLeft <= 72) {
                    $tag = 'Expires Soon';
                } else {
                    $tag = '';
                }
            } elseif ($periodDays > 0) {
                $expiresCarbon = Carbon::now()->addDays($periodDays);
                $expires_at = $expiresCarbon->format('d/m/Y H:i');
                $expires_at_iso = $expiresCarbon->toIsoString();
                $expires_at_db = $expiresCarbon->toDateTimeString();
                $hoursLeft = ($expiresCarbon->getTimestamp() - Carbon::now()->getTimestamp()) / 3600;
                if ($hoursLeft >= 0 && $hoursLeft <= 72) {
                    $tag = 'Expires Soon';
                } else {
                    $tag = '';
                }
            } else {
                $expires_at = null;
                $expires_at_iso = null;
                $tag = '';
            }

            // Include ineligible rules in the output but mark their status so UI can still show expiry badge
            $status = $ineligible ? 'ineligible' : 'active';

            // Prefer materialized progress if present (ensure UI shows credited/completed state)
            try {
                $prog = DriverBonusProgress::where('driver_id', $driverId)
                    ->where('bonus_rule_id', $rule->id)
                    ->first();
                if ($prog) {
                    // If already credited, prefer credited state so UI shows completed/blurred card.
                    if (!empty($prog->credited_at)) {
                        $status = 'credited';
                        $tag = $tag ?: 'Complete';
                    } elseif (!empty($prog->status)) {
                        $status = $prog->status;
                    }

                    // Only prefer materialized current/percent if the stored window matches this evaluation window.
                    $progWindowMatches = false;
                    try {
                        if ($prog->window_start && $windowStart) {
                            $progWindowMatches = Carbon::parse($prog->window_start)->eq(Carbon::parse($windowStart));
                        } elseif (empty($prog->window_start) && empty($windowStart)) {
                            $progWindowMatches = true;
                        }
                        if ($progWindowMatches) {
                            if (!is_null($prog->current_value)) {
                                $current = $prog->current_value;
                            }
                            if (!is_null($prog->percent)) {
                                $computedPercent = (int)$prog->percent;
                            }
                        }
                    } catch (\Throwable $_) {
                        // ignore parsing problems and fall back to computed values
                    }
                }
            } catch (\Throwable $_) {
                // ignore if model/table not present yet
            }

            // For rating-based rules, re-check eligibility even if materialized progress exists.
            // This prevents stale materialized rows from showing avg_rating cards when the driver no longer meets the threshold.
            if (str_contains($type, 'rating')) {
                $neededCheck = (int)($rule->number_of_rides ?? $target);
                $thresholdCheck = floatval($rule->threshold ?? 4.5);
                $ratingsCheck = $this->repo->getRecentRatingsBetween($driverId, $neededCheck, $windowStart, $windowEnd)->slice(0, $neededCheck)->map(fn($v) => floatval($v));
                $countRatingsCheck = $ratingsCheck->count();
                $avgCheck = $countRatingsCheck ? $ratingsCheck->avg() : 0.0;

                $alreadyCredited = isset($prog) && !empty($prog->credited_at);
                if (! $alreadyCredited && !($countRatingsCheck >= $neededCheck && $avgCheck >= $thresholdCheck)) {
                    // driver does not currently meet the rating requirement — do not include this rule in the UI
                    continue;
                }
            }

            // compute percent for UI convenience (prefer materialized percent if present)
            $percent = 0;
            if (!empty($target) && $target > 0) {
                $percent = (int) floor(min(100, ($current / $target) * 100));
            }
            // If materialized percent is available and its window matched, prefer it (useful for exact historical snapshots).
            if (isset($computedPercent)) {
                $percent = (int) $computedPercent;
            }

            $bonuses[] = (object)[
                'bonus_rule_id' => $rule->id,
                'type' => $rule->type ?? 'ride_count',
                'title' => $title,
                'subtitle' => $subtitle,
                'amount' => $amount,
                'current' => $current,
                'target' => $target ?: 0,
                'percent' => $percent,
                'reward_transaction_id' => isset($prog) ? ($prog->reward_transaction_id ?? null) : null,
                'expires_at' => $expires_at_db ?? null,
                'expires_at_iso' => $expires_at_iso ?? null,
                'tag' => $tag,
                'status' => $status,
                'ineligible' => $ineligible,
            ];
        }

        return $bonuses;
    }
}


