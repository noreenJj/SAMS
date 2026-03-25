<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoadTestTicketSeeder extends Seeder
{
    // ── Configuration ─────────────────────────────────────────────────────────
    const TOTAL       = 500_000;
    const BATCH_SIZE  = 2_000;
    const EXPORT_FILE = 'storage/app/load_test_ticket_ids.json';

    /**
     * VIP season range embedded in every VIP ticketId.
     * Update this to match the actual DITF season dates each year.
     * Format: YYYYMMDD-YYYYMMDD
     */
    const VIP_SEASON = '20260724-20260802';

    /**
     * Date split for non-VIP tickets (out of 10):
     *   - 7 → today      (Flutter will accept ✓)
     *   - 3 → yesterday  (Flutter will INSTANTLY reject client-side — no API call)
     *
     * VIP tickets always get the season range — Flutter never checks their date.
     */
    const TODAY_SHARE     = 7; // positions 0–6  → today
    const YESTERDAY_SHARE = 3; // positions 7–9  → yesterday

    // ── Fallback packages if vip_ticket_packages table is empty ───────────────
    const FALLBACK_PACKAGES = [
        ['name' => 'Adult Entry',   'amount' => 3000],
        ['name' => 'Student Entry', 'amount' => 1000],
        ['name' => 'Child Entry',   'amount' => 1000],
        ['name' => 'Weekend Pass',  'amount' => 4000],
        ['name' => 'VIP Entry',     'amount' => 1500000],
    ];

    public function run(): void
    {
        $this->command->info('🎫 Starting LoadTest Ticket Seeder (Smart Format)...');
        $this->command->info('   Total tickets  : ' . number_format(self::TOTAL));
        $this->command->info('   Batch size      : ' . number_format(self::BATCH_SIZE));
        $this->command->newLine();

        // ── Load real ticket packages ─────────────────────────────────────────
        $dbPackages = DB::table('vip_ticket_packages')
            ->where('packageStatus', 1)
            ->select('package_discriptions as name', 'package_cost as amount')
            ->get()
            ->map(fn ($p) => ['name' => $p->name, 'amount' => (int) $p->amount])
            ->toArray();

        $packages = count($dbPackages) > 0 ? $dbPackages : self::FALLBACK_PACKAGES;
        $pkgCount = count($packages);

        $this->command->info('📦 Using ' . $pkgCount . ' ticket type(s):');
        foreach ($packages as $pkg) {
            $this->command->line('   • ' . $pkg['name'] . ' — ' . number_format($pkg['amount']) . ' TZS');
        }
        $this->command->newLine();

        // ── Dates ─────────────────────────────────────────────────────────────
        $todayDb        = now()->format('Y-m-d');       // stored in visitDate column
        $yesterdayDb    = now()->subDay()->format('Y-m-d');
        $todayStr       = now()->format('Ymd');         // YYYYMMDD for ticketId smart format
        $yesterdayStr   = now()->subDay()->format('Ymd');
        $seededAt       = now()->toDateTimeString();    // stored in ticketDate (used for cleanup)

        $this->command->info('📅 Date distribution (non-VIP tickets):');
        $this->command->line('   Today     → ' . $todayDb    . '  (' . self::TODAY_SHARE     . '/10 tickets) — Flutter accepts ✓');
        $this->command->line('   Yesterday → ' . $yesterdayDb . ' (' . self::YESTERDAY_SHARE . '/10 tickets) — Flutter rejects instantly ✗');
        $this->command->line('   VIP       → season ' . self::VIP_SEASON . ' (never expires)');
        $this->command->newLine();

        // ── Disable FK checks + keys for bulk insert ──────────────────────────
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::statement('ALTER TABLE produced_tickets DISABLE KEYS');

        $bar = $this->command->getOutput()->createProgressBar(self::TOTAL);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% — %elapsed:6s% elapsed');
        $bar->start();

        $exportRows = [];   // [{id, format, date}]
        $batches    = intdiv(self::TOTAL, self::BATCH_SIZE);
        $countToday     = 0;
        $countYesterday = 0;
        $countVip       = 0;

        for ($b = 0; $b < $batches; $b++) {
            $rows = [];

            for ($i = 0; $i < self::BATCH_SIZE; $i++) {
                $position = $b * self::BATCH_SIZE + $i;
                $pkg      = $packages[$position % $pkgCount]; // round-robin
                $isVip    = $pkg['amount'] >= 1500000;

                // ── Build smart ticketId ──────────────────────────────────────
                // Format:  TICKET|YYYYMMDD|<uuid>   (regular — single-day)
                //          VIP|YYYYMMDD-YYYYMMDD|<uuid>  (VIP — season range)
                $uuid = (string) Str::uuid();

                if ($isVip) {
                    $ticketId  = 'VIP|' . self::VIP_SEASON . '|' . $uuid;
                    $visitDate = $todayDb;
                    $countVip++;
                } else {
                    // 7 out of 10 → today, 3 out of 10 → yesterday
                    $slot = $position % 10;
                    if ($slot < self::TODAY_SHARE) {
                        $ticketId  = 'TICKET|' . $todayStr . '|' . $uuid;
                        $visitDate = $todayDb;
                        $countToday++;
                    } else {
                        $ticketId  = 'TICKET|' . $yesterdayStr . '|' . $uuid;
                        $visitDate = $yesterdayDb;
                        $countYesterday++;
                    }
                }

                $rows[] = [
                    'ticketId'     => $ticketId,
                    'bookingId'    => (string) Str::uuid(),
                    'ticketNo'     => strtoupper(Str::random(3)) . '-' . strtoupper(Str::random(8)),
                    'ticketStatus' => 1,
                    'scanCount'    => 0,
                    'ticketAmount' => $pkg['amount'],
                    'customerName' => 'Load Test User ' . ($position + 1),
                    'ticketName'   => $pkg['name'],
                    'visitDate'    => $visitDate,
                    'ticketDate'   => $seededAt,
                ];

                $exportRows[] = [
                    'id'        => $ticketId,
                    'type'      => $isVip ? 'VIP' : 'TICKET',
                    'visitDate' => $visitDate,
                    'amount'    => $pkg['amount'],
                ];
            }

            DB::table('produced_tickets')->insert($rows);
            $bar->advance(self::BATCH_SIZE);
        }

        // ── Re-enable keys + FK checks ────────────────────────────────────────
        DB::statement('ALTER TABLE produced_tickets ENABLE KEYS');
        DB::statement('ANALYZE TABLE produced_tickets');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $bar->finish();
        $this->command->newLine(2);

        // ── Export to JSON for k6 load test scripts ───────────────────────────
        $this->command->info('💾 Exporting ticket data to: ' . self::EXPORT_FILE);
        file_put_contents(
            base_path(self::EXPORT_FILE),
            json_encode([
                'generated_at'    => $seededAt,
                'today'           => $todayDb,
                'yesterday'       => $yesterdayDb,
                'vip_season'      => self::VIP_SEASON,
                'total'           => count($exportRows),
                'count_today'     => $countToday,
                'count_yesterday' => $countYesterday,
                'count_vip'       => $countVip,
                'tickets'         => $exportRows,
            ], JSON_PRETTY_PRINT)
        );

        $this->command->newLine();
        $this->command->info('✅ Done!');
        $this->command->table(
            ['Metric', 'Value'],
            [
                ['Total inserted',           number_format(self::TOTAL)],
                ['Today tickets (valid)',     number_format($countToday)    . ' — Flutter accepts ✓'],
                ['Yesterday tickets (stale)', number_format($countYesterday). ' — Flutter rejects instantly ✗'],
                ['VIP tickets (no expiry)',   number_format($countVip)      . ' — season ' . self::VIP_SEASON],
                ['Ticket types used',         $pkgCount],
                ['Seed date (for cleanup)',   $todayDb],
                ['Export file',               self::EXPORT_FILE],
                ['To wipe THIS run',
                    "DELETE FROM produced_tickets\n  WHERE DATE(ticketDate) = '{$todayDb}'\n  AND customerName LIKE 'Load Test User %'"],
            ]
        );
    }
}
