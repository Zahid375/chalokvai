<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\User;
use App\Models\FareSetting;

class GenerateTestBookings extends Command
{
    protected $signature = 'generate:test-bookings {count=10} {--payment=card}';
    protected $description = 'Generate test bookings with optional payment_method';

    public function handle()
    {
        $count = (int)$this->argument('count');
        $payment = $this->option('payment');

        $this->info("Generating {$count} bookings with payment_method={$payment}");

        // Ensure there is at least one customer and one city/fare setting
        $customer = User::where('role', 'customer')->first();
        if (!$customer) {
            $customer = User::create(['name' => 'Test Customer', 'phone' => '01000000000', 'role' => 'customer']);
        }
        $city = DB::table('cities')->first();
        if (!$city) {
            DB::table('cities')->insert(['name' => 'Test City', 'country_code' => 'BD', 'timezone' => 'UTC', 'created_at' => now(), 'updated_at' => now()]);
            $city = DB::table('cities')->first();
        }

        for ($i = 0; $i < $count; $i++) {
            $pickup = 'Pickup ' . random_int(1, 9999);
            $booking = Booking::create([
                'service_type' => 'hourly',
                'city' => $city->name,
                'pickup_time' => now()->addMinutes(rand(10, 120)),
                'pickup_location' => $pickup,
                'customer_name' => $customer->name,
                'customer_phone' => $customer->phone,
                'payment_method' => $payment,
                'booking_status' => 'pending',
                'payment_status' => 'pending',
                'estimated_fare' => rand(100, 1000),
                'currency' => 'BDT',
                'user_id' => $customer->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // create initial payment if non-cash
            if (!empty($payment) && strtolower($payment) !== 'cash') {
                DB::table('payments')->insert([
                    'booking_id' => $booking->id,
                    'user_id' => $customer->id,
                    'amount' => $booking->estimated_fare,
                    'currency' => $booking->currency,
                    'provider' => $payment,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->info('Done');
        return 0;
    }
}
