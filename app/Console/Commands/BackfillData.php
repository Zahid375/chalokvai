<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillData extends Command
{
    protected $signature = 'app:backfill {--dry-run}';
    protected $description = 'Backfill cities, bookings.city_id, public_code, created_by and source';

    public function handle(): int
    {
        $dry = $this->option('dry-run');

        // 1) Cities from bookings.city
        $cities = DB::table('bookings')->select('city')->whereNotNull('city')->distinct()->pluck('city');
        foreach ($cities as $name) {
            $exists = DB::table('cities')->where('name', $name)->exists();
            if (!$exists) {
                $this->line("Adding city: {$name}");
                if (!$dry) {
                    DB::table('cities')->insert([
                        'name' => $name,
                        'country_code' => 'BD',
                        'state_code' => null,
                        'timezone' => 'Asia/Dhaka',
                        'active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // 2) bookings.city_id
        $bookings = DB::table('bookings')->select('id','city')->whereNull('city_id')->whereNotNull('city')->limit(50000)->get();
        foreach ($bookings as $b) {
            $cityId = DB::table('cities')->where('name', $b->city)->value('id');
            if ($cityId) {
                if (!$dry) {
                    DB::table('bookings')->where('id', $b->id)->update(['city_id' => $cityId]);
                }
            }
        }

        // 3) public_code for bookings
        $toCode = DB::table('bookings')->select('id')->whereNull('public_code')->limit(50000)->get();
        foreach ($toCode as $row) {
            $prefix = 'BK-' . now()->format('Ym') . '-';
            $code = null;
            for ($i=0; $i<5; $i++) {
                $candidate = $prefix . str_pad((string)random_int(1, 99999), 5, '0', STR_PAD_LEFT);
                $exists = DB::table('bookings')->where('public_code', $candidate)->exists();
                if (!$exists) { $code = $candidate; break; }
            }
            if ($code && !$dry) {
                DB::table('bookings')->where('id', $row->id)->update(['public_code' => $code]);
            }
        }

        // 4) created_by and source defaults
        DB::table('bookings')->whereNull('created_by')->update(['created_by' => DB::raw('user_id')]);
        DB::table('bookings')->whereNull('source')->update(['source' => 'web']);

        $this->info('Backfill complete');
        return Command::SUCCESS;
    }
}
