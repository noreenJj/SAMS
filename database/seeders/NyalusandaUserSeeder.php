<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class NyalusandaUserSeeder extends Seeder
{
    public function run(): void
    {
        $roleId = Schema::hasTable('roles')
            ? Role::findOrCreate('Exhibitor', 'web')->getKey()
            : null;

        $timestamps = array_intersect_key([
            'user_created_at' => now(),
            'updated_at' => null,
        ], array_flip(Schema::getColumnListing('users')));

        // Primary account — gmail
        $uuid1 = '16932621-9dc9-461e-8d8a-172a96bf76e5'; 
        DB::table('users')->updateOrInsert(
            ['id' => 4734],
            [
                'user_uuid'         => $uuid1,
                'email'             => 'nyalusanda@gmail.com',
                'phone_number'      => '255757240199',
                'role'              => $roleId,
                'profile_image'     => $uuid1 . '_personal.jpg',
                'email_verified_at' => null,
                'password'          => Hash::make('Password@123'),
                'api_token'         => Str::random(60),
                'remember_token'    => Str::random(60),
                ...$timestamps,
                'user_ip_address'   => null,
                'user_signature'    => null,
                'user_status'       => 1,
                'first_name'        => 'Nyalusanda',
                'middle_name'       => null,
                'last_name'         => 'Nyanda',
                'account_status'    => 0,
                'account_type'      => 1,
                'password_updated'  => 0,
                'profile_updated'   => 0,
                'myCompany'         => null,
                'isAcceptedTerms'   => 0,
            ]
        );

        // Work account — tantrade.go.tz
        $uuid2 = 'a36f14ac-705a-46e9-a0b7-bde6dc016b12'; 
        DB::table('users')->updateOrInsert(
            ['id' => 4735],
            [
                'user_uuid'         => $uuid2,
                'email'             => 'nyanda.nyalusanda@tantrade.go.tz',
                'phone_number'      => '255757240199',
                'role'              => $roleId,
                'profile_image'     => $uuid2 . '_personal.jpg',
                'email_verified_at' => null,
                'password'          => Hash::make('Password@123'),
                'api_token'         => Str::random(60),
                'remember_token'    => Str::random(60),
                ...$timestamps,
                'user_ip_address'   => null,
                'user_signature'    => null,
                'user_status'       => 1,
                'first_name'        => 'Nyalusanda',
                'middle_name'       => null,
                'last_name'         => 'Nyanda',
                'account_status'    => 0,
                'account_type'      => 1,
                'password_updated'  => 0,
                'profile_updated'   => 0,
                'myCompany'         => null,
                'isAcceptedTerms'   => 0,
            ]
        );
    }
}