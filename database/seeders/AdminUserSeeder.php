<?php

namespace Database\Seeders;

use App\Models\User;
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
        $this->seedUser(
            9999,
            'Super Admin',
            'Admin@123',
            [
                'email' => 'admin@tantrade.go.tz',
                'phone_number' => '255700000000',
                'first_name' => 'Super',
                'middle_name' => null,
                'last_name' => 'Admin',
                'account_type' => '1',
            ],
            'Super Admin'
        );
    }

    private function seedUser(int $id, string $roleName, string $password, array $profile, string $label): void
    {
        $roleId = Role::findOrCreate($roleName, 'web')->getKey();
        $existing = DB::table('users')->where('id', $id)->first()
            ?: DB::table('users')->where('email', $profile['email'])->first();

        $desired = array_merge($profile, [
            'role' => $roleId,
            'user_status' => '1',
            'account_status' => '1',
            'password_updated' => 1,
            'profile_updated' => 1,
            'isAcceptedTerms' => 1,
        ]);

        if ($existing) {
            $changes = [];
            foreach ($desired as $column => $value) {
                if ($this->normalize($existing->{$column} ?? null) !== $this->normalize($value)) {
                    $changes[$column] = $value;
                }
            }

            if ($changes !== []) {
                $changes['updated_at'] = now();
                DB::table('users')->where('id', $existing->id)->update($changes);
                $this->command->info("Updated {$label}: " . implode(', ', array_keys($changes)));
            } else {
                $this->command->info("Skipped {$label}: already up to date");
            }

            $this->syncRole($existing->id, $roleName);
            $this->command->info("   Email: {$profile['email']}");
            return;
        }

        DB::table('users')->insert(array_merge($desired, [
            'id' => $id,
            'user_uuid' => (string) Str::uuid(),
            'profile_image' => null,
            'email_verified_at' => now(),
            'password' => Hash::make($password),
            'api_token' => Str::random(80),
            'remember_token' => Str::random(60),
            'user_created_at' => now(),
            'updated_at' => now(),
            'user_ip_address' => null,
            'user_signature' => null,
            'myCompany' => null,
        ]));

        $this->syncRole($id, $roleName);
        $this->command->info("Created {$label}:");
        $this->command->info("   Email: {$profile['email']}");
        $this->command->info("   Password: {$password}");
    }

    private function syncRole(int $userId, string $roleName): void
    {
        $user = User::find($userId);
        if ($user) {
            $user->syncRoles([$roleName]);
        }
    }

    private function normalize($value): string
    {
        if ($value === null) {
            return '';
        }

        return (string) $value;
    }
}
