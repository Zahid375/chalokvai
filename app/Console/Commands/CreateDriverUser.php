<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateDriverUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-driver';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test driver user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::updateOrCreate(
            ['email' => 'driver@example.com'],
            [
                'name' => 'Test Driver',
                'password' => Hash::make('password'),
                'role' => User::ROLE_DRIVER,
                'email_verified_at' => now(),
            ]
        );

        $this->info("Driver user created: {$user->email}");
    }
}
