<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoadTestTicketSeeder extends Seeder
{
    // ── Configuration ────────────────────────────────────────────────────
    const TOTAL       = 500_000;
    const BATCH_SIZE  = 2_000;
    const EXPORT_FILE = 'storage/app/load_test_ticket_ids.json';

    // ── Fallback packages if vip_ticket_packages table is empty ──────────
    const FALLBACK_PACKAGES = [
        ['name' => 'Adult Entry',    'amount' => 3000],
        ['name' => 'Student Entry',  'amount' => 1000],
        ['name' => 'Child Entry',    'amount' => 1000],
        ['name' => 'Weekend Pass',   'amount' => 4000],
        ['name' => 'VIP Entry',      'amount' => 1500000],
    ];

    public function run(): void
    {
        $this->command->info('🎫 Starting LoadTest Ticket Seeder...');
        $this->command->info('   Total tickets : ' . number_format(self::TOTAL));
        $this->command->info('   Batch size     : ' . number_format(self::BATCH_SIZE));
        $this->command->newLine();

        // ── Load real ticket packages from the database ───────────────────
        $dbPackages = DB::table('vip_ticket_packages')
            ->where('packageStatus', 1)
            ->select('package_discriptions as name', 'package_cost as amount')
            ->get()
            ->map(fn ($p) => ['name' => $p->name, 'amount' => (int) $p->amount])
            ->toArray();

        $packages = count($dbPackages) > 0 ? $dbPackages : self::FALLBACK_PACKAGES;

        $this->command->info('📦 Using ' . count($packages) . ' ticket type(s):');
        foreach ($packages as $pkg) {
            $this->command->line('   • ' . $pkg['name'] . ' — ' . number_format($pkg['amount']) . ' TZS');
        }
        $this->command->newLine();

        // ── The seeder date: stored in ticketDate, used to identify this run ─
        $seedDate = now()->format('Y-m-d');

        // ── Disable FK checks + keys for faster bulk insert ───────────────
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::statement('ALTER TABLE produced_tickets DISABLE KEYS');

        $bar = $this->command->getOutput()->createProgressBar(self::TOTAL);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% — %elapsed:6s% elapsed');
        $bar->start();

        $exportIds    = [];
        $batches      = intdiv(self::TOTAL, self::BATCH_SIZE);
        $visitDate    = $seedDate;
        $pkgCount     = count($packages);
        $seededAt     = now()->toDateTimeString();

        for ($b = 0; $b < $batches; $b++) {
            $rows = [];

            for ($i = 0; $i < self::BATCH_SIZE; $i++) {
                $ticketId  = (string) Str::uuid();
                $pkg       = $packages[($b * self::BATCH_SIZE + $i) % $pkgCount]; // round-robin distribution

                $rows[] = [
                    'ticketId'     => $ticketId,
                    'bookingId'    => (string) Str::uuid(),
                    'ticketNo'     => strtoupper(Str::random(3)) . '-' . strtoupper(Str::random(8)),
                    'ticketStatus' => 1,
                    'scanCount'    => 0,
                    'ticketAmount' => $pkg['amount'],
                    'customerName' => 'Load Test User ' . ($b * self::BATCH_SIZE + $i + 1),
                    'ticketName'   => $pkg['name'],
                    'visitDate'    => $visitDate,
                    'ticketDate'   => $seededAt,
                ];
                $exportIds[] = $ticketId;
            }

            DB::table('produced_tickets')->insert($rows);
            $bar->advance(self::BATCH_SIZE);
        }

        // ── Re-enable keys + FK checks ────────────────────────────────────
        DB::statement('ALTER TABLE produced_tickets ENABLE KEYS');
        DB::statement('ANALYZE TABLE produced_tickets');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $bar->finish();
        $this->command->newLine(2);

        // ── Export ticket IDs for k6 ──────────────────────────────────────
        $this->command->info('💾 Exporting ticket IDs to: ' . self::EXPORT_FILE);
        file_put_contents(
            base_path(self::EXPORT_FILE),
            json_encode($exportIds, JSON_PRETTY_PRINT)
        );

        $this->command->newLine();
        $this->command->info('✅ Done!');
        $this->command->table(
            ['Metric', 'Value'],
            [
                ['Tickets inserted',  number_format(self::TOTAL)],
                ['Ticket types used', count($packages)],
                ['Seed date',         $seedDate],
                ['Export file',       self::EXPORT_FILE],
                ['Ticket IDs ready',  number_format(count($exportIds))],
                ['To wipe THIS run',  "DELETE FROM produced_tickets WHERE DATE(ticketDate) = '{$seedDate}' AND customerName LIKE 'Load Test User %'"],
            ]
        );
    }
}
