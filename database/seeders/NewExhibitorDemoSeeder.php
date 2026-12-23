<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * TEST DATA ONLY: an exhibitor with a verified company who has not booked
 * anything yet: no booth, no invoice, no badges and no contract.
 *
 *   php artisan db:seed --class=NewExhibitorDemoSeeder
 *   NEW_EXHIBITOR_REMOVE=1 php artisan db:seed --class=NewExhibitorDemoSeeder   (removes it)
 *
 * Running it again clears whatever this exhibitor booked and starts fresh.
 * Never run on production.
 */
class NewExhibitorDemoSeeder extends Seeder
{
    private const EMAIL = 'rehema@practice.test';
    private const PASSWORD = 'Asali-5186'; // practice login only
    private const REG = 'PRACTICE-04';
    private const COMPANY = 'SINGIDA HONEY LTD (PRACTICE)';

    public function run()
    {
        if (app()->environment('production')) {
            $this->command->error('Refusing to add a demo exhibitor in production.');
            return;
        }

        DB::transaction(function () {
            $this->remove();
            if (!env('NEW_EXHIBITOR_REMOVE')) {
                $this->create();
            }
        });

        if (env('NEW_EXHIBITOR_REMOVE')) {
            $this->command->info(self::COMPANY . ' and its login removed.');
            return;
        }
        $this->command->info(self::COMPANY . ' is ready, with nothing booked. Login: ' . self::EMAIL . ' (password is in this seeder file).');
        $open = $this->openBooth();
        $open
            ? $this->command->info("Open booth for this company: {$open->boothNo} in {$open->pavilionName}. Book it at /spaceAllocation/booking/{$open->pavilionID}")
            : $this->command->warn('No open booth found for the current event, so nothing can be booked.');
        if (DB::table('default_settings')->value('applicationStatus') === 'CLOSED') {
            $this->command->warn('Applications are CLOSED in Default Settings, so booking is refused until they are opened.');
        }
    }

    /** An open booth in the hall and sector with the most open booths. A booking is refused when the sector is not allowed there. */
    private function openBooth()
    {
        $event = DB::table('events')->where('event_status', 1)->value('event_id');
        $best = $this->openBooths($event)->groupBy('d.participants', 'b.pavilionID')
            ->orderByRaw('COUNT(DISTINCT b.boothID) DESC')->first(['d.participants', 'b.pavilionID']);

        return $best ? $this->openBooths($event)->where('d.participants', $best->participants)->where('b.pavilionID', $best->pavilionID)
            ->orderBy('b.boothNo')->first(['b.boothID', 'b.boothNo', 'p.pavilionID', 'p.pavilionName', 'd.participants as sector']) : null;
    }

    private function openBooths($event)
    {
        return DB::table('area_distributions as d')
            ->join('booths as b', 'b.boothID', '=', 'd.spaceId')
            ->join('pavilions as p', 'p.pavilionID', '=', 'b.pavilionID')
            ->join('space_categories as c', 'c.category_id', '=', 'p.pavilionCategory')
            ->join('booth_categories as k', 'k.booth_category_id', '=', 'b.booth_category')
            ->where('c.category_event', $event)
            ->where('p.space_status', 'UNRESERVED')
            ->where('b.bookingStatus', 'UNRESERVED')
            ->whereNotExists(fn ($q) => $q->selectRaw(1)->from('booked_pavilions as x')
                ->whereColumn('x.pavilionID', 'b.boothID')->where('x.exhibition_year', $event));
    }

    private function create(): void
    {
        $companyID = (string) Str::uuid();
        DB::table('companies')->insert([
            'companyID' => $companyID,
            'companyName' => self::COMPANY,
            'registrationID' => self::REG,
            'companyEmail' => self::EMAIL,
            'companyPhone' => '255700000004',
            'companyCategory' => 'Small Traders',
            'companyLocation' => 'Tanzania',
            'companyAddress' => 'P.O. BOX 0000, SINGIDA (PRACTICE)',
            'companySector' => optional($this->openBooth())->sector ?? DB::table('sectors')->value('sectorID'),
            'originality' => 'DOMESTIC',
            'status' => 1,
            'isAcceptedTerms' => 1,
            'lastUpdatedOn' => date('Y'),
        ]);

        $role = Role::findByName('Customer');
        $user = new User();
        $user->forceFill([
            'user_uuid' => (string) Str::uuid(),
            'email' => self::EMAIL,
            'first_name' => 'Rehema',
            'last_name' => 'Nyerere',
            'phone_number' => '255700000004',
            'role' => $role->id,
            'password' => Hash::make(self::PASSWORD),
            'account_type' => 2,
            'account_status' => 1,
            'password_updated' => 1,
            'profile_updated' => 1,
            'isAcceptedTerms' => 1,
            'myCompany' => $companyID,
            'email_verified_at' => now(),
        ])->save();
        $user->assignRole($role);

        DB::table('company_admins')->insert([
            'referenceId' => (string) Str::uuid(),
            'companyId' => $companyID,
            'adminId' => $user->user_uuid,
        ]);
    }

    /** Removes the exhibitor and everything booked, billed or signed for it since. */
    private function remove(): void
    {
        $users = User::where('email', self::EMAIL)->get();
        // Bookings can carry the user's ID in place of the company's, so look for both.
        $ids = DB::table('companies')->where('registrationID', self::REG)->pluck('companyID')
            ->merge($users->pluck('user_uuid'))->filter()->values();

        $pavilions = DB::table('booked_pavilions')->whereIn('companyID', $ids)->pluck('pavilionID');
        $booths = DB::table('booked_booths')->whereIn('companyID', $ids)->pluck('boothID')->merge($pavilions);
        DB::table('pavilions')->whereIn('pavilionID', $pavilions)->update(['bookingStatus' => 0]);
        DB::table('booths')->whereIn('boothID', $booths)->update(['bookingStatus' => 0]);

        DB::table('booking_movements')->whereIn('booking_id', DB::table('booked_pavilions')->whereIn('companyID', $ids)->pluck('bookingID'))->delete();
        DB::table('particulars')->whereIn('advice_note_id', DB::table('advice_notes')->whereIn('company_id', $ids)->pluck('advice_note_id'))->delete();
        foreach (DB::table('signed_contracts')->where('registration_id', self::REG)->pluck('signature_path') as $path) {
            Storage::disk('public')->delete($path);
        }
        DB::table('signed_contracts')->where('registration_id', self::REG)->delete();
        DB::table('contract_organisers')->where('registration_id', self::REG)->delete();

        foreach ([
            'service_charges' => 'company_id', 'car_stickers' => 'company_id', 'company_members' => 'company_id',
            'badges_allocations' => 'company_id', 'exhibition_products' => 'exhibitor_id', 'booked_booths' => 'companyID',
            'booked_pavilions' => 'companyID', 'advice_notes' => 'company_id', 'exhibitors' => 'exhibitor_id',
            'company_admins' => 'companyId',
        ] as $table => $column) {
            DB::table($table)->whereIn($column, $ids)->delete();
        }

        foreach ($users as $user) {
            $user->syncRoles([]);
            DB::table('users')->where('id', $user->id)->delete();
        }
        DB::table('companies')->where('registrationID', self::REG)->delete();
    }
}
