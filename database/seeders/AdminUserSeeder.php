<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Check if admin already exists
        $exists = DB::table('users')->where('email', 'admin@tantrade.com')->first();

        if (!$exists) {
            // Create Super Admin account
            DB::table('users')->insert([
                'id' => 9999,
                'user_uuid' => (string) Str::uuid(),
                'email' => 'admin@tantrade.com',
                'phone_number' => '255700000000',
                'role' => Role::findOrCreate('Super Admin', 'web')->getKey(),
                'profile_image' => null,
                'email_verified_at' => now(),
                'password' => Hash::make('Admin@123'),
                'api_token' => Str::random(80),
                'remember_token' => Str::random(60),
                'user_created_at' => now(),
                'updated_at' => now(),
                'user_ip_address' => null,
                'user_signature' => null,
                'user_status' => '1',
                'first_name' => 'Super',
                'middle_name' => null,
                'last_name' => 'Admin',
                'account_status' => '1',
                'account_type' => '1', // Internal
                'password_updated' => 1,
                'profile_updated' => 1,
                'myCompany' => null,
                'isAcceptedTerms' => 1,
            ]);

            $this->command->info('✅ Super Admin account created:');
            $this->command->info('   Email: admin@tantrade.com');
            $this->command->info('   Password: Admin@123');
        } else {
            $this->command->info('⚠️  Admin account already exists');
            $this->command->info('   Email: admin@tantrade.com');
        }

        // Also create a test exhibitor account
        $exhibitorExists = DB::table('users')->where('email', 'exhibitor@tantrade.com')->first();

        if (!$exhibitorExists) {
            DB::table('users')->insert([
                'id' => 9998,
                'user_uuid' => (string) Str::uuid(),
                'email' => 'exhibitor@tantrade.com',
                'phone_number' => '255700000001',
                'role' => Role::findOrCreate('Exhibitor', 'web')->getKey(),
                'profile_image' => null,
                'email_verified_at' => now(),
                'password' => Hash::make('Exhibitor@123'),
                'api_token' => Str::random(80),
                'remember_token' => Str::random(60),
                'user_created_at' => now(),
                'updated_at' => now(),
                'user_ip_address' => null,
                'user_signature' => null,
                'user_status' => '1',
                'first_name' => 'Test',
                'middle_name' => null,
                'last_name' => 'Exhibitor',
                'account_status' => '1',
                'account_type' => '2', // External
                'password_updated' => 1,
                'profile_updated' => 1,
                'myCompany' => null,
                'isAcceptedTerms' => 1,
            ]);

            $this->command->info('✅ Test Exhibitor account created:');
            $this->command->info('   Email: exhibitor@tantrade.com');
            $this->command->info('   Password: Exhibitor@123');
        }
    }
}