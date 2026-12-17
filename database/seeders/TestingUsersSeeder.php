<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use Spatie\Permission\Models\Role;

class TestingUsersSeeder extends Seeder
{
    public function run()
    {
        if (app()->environment('production')) {
            $this->command->error('TestingUsersSeeder hairuhusiwi kwenye production!');
            return;
        }

        $password = Hash::make('Password@123');

        // [spatie_role_name, email, first, last, account_type(1=staff|2=external)]
        $users = [
            ['Super Admin',                                 'test.superadmin@tradefair.local',  'Test','SuperAdmin','1'],
            ['admin',                                       'test.admin@tradefair.local',       'Test','Admin','1'],
            ['SAC Officer',                                 'test.sac@tradefair.local',         'Test','SAC','1'],
            ['Chief Accountant (CA)',                       'test.ca@tradefair.local',          'Test','CA','1'],
            ['Accountant Officer',                          'test.accountant@tradefair.local',  'Test','Accountant','1'],
            ['Internal Auditor',                            'test.auditor@tradefair.local',     'Test','Auditor','1'],
            ['Director General (DG)',                       'test.dg@tradefair.local',          'Test','DG','1'],
            ['Director of Trade Promotion (DTP)',           'test.dtp@tradefair.local',         'Test','DTP','1'],
            ['Principal Trade Officer',                     'test.pto@tradefair.local',         'Test','PTO','1'],
            ['Trade Officer',                               'test.to@tradefair.local',          'Test','TO','1'],
            ['ICT-Officer',                                 'test.ict@tradefair.local',         'Test','ICT','1'],
            ['Manager Of Information and Communication Technology', 'test.mgrict@tradefair.local','Test','MgrICT','1'],
            ['Manager Of Trade Promotion / Marketing',      'test.mgrtp@tradefair.local',       'Test','MgrTP','1'],
            ['MIT',                                         'test.mit@tradefair.local',         'Test','MIT','1'],
            ['Badges Printer',                              'test.badgeprinter@tradefair.local','Test','BadgePrinter','1'],
            ['Uploader',                                    'test.uploader@tradefair.local',    'Test','Uploader','1'],
            ['Customer',                                    'test.customer@tradefair.local',    'Test','Customer','2'],
            ['Exhibitor',                                   'test.exhibitor@tradefair.local',   'Test','Exhibitor','2'],
        ];

        $baseId = 9100;
        $created = 0;

        foreach ($users as $i => [$roleName, $email, $first, $last, $accountType]) {
            $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();
            if (!$role) {
                $this->command->warn("Role '{$roleName}' haipo - nimeruka.");
                continue;
            }

            $data = [
                'user_uuid'         => (string) Str::uuid(),
                'email'             => $email,
                'first_name'        => $first,
                'middle_name'       => null,
                'last_name'         => $last,
                'phone_number'      => '2559000' . str_pad((string)($baseId + $i), 5, '0', STR_PAD_LEFT),
                'password'          => $password,
                'role'              => (string) $role->id,
                'account_type'      => $accountType,
                'account_status'    => '1',
                'user_status'       => '1',
                'email_verified_at' => now(),
                'password_updated'  => 1,
                'profile_updated'   => 1,
                'isAcceptedTerms'   => 1,
                'api_token'         => Str::random(80),
                'remember_token'    => Str::random(60),
                'user_created_at'   => now(),
                'updated_at'        => now(),
            ];

            $existing = DB::table('users')->where('email', $email)->first();

            if (!$existing) {
                $data['id'] = $baseId + $i;
                DB::table('users')->insert($data);
                $action = 'CREATED';
            } else {
                DB::table('users')->where('email', $email)->update($data);
                $action = 'UPDATED';
            }

            $user = User::where('email', $email)->first();
            $user->syncRoles([$roleName]);

            $permCount = $role->permissions()->count();
            $this->command->info("[{$action}] role_id={$role->id} | {$roleName} ({$permCount} perms)");
            $this->command->line("   {$email} / Password@123");
            $created++;
        }

        $this->command->newLine();
        $this->command->info("{$created} test users tayari. Password: Password@123");
    }
}