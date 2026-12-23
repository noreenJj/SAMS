<?php

namespace App\Console\Commands;

use App\Services\InvoiceSpace;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/** Transfers approved before invoices followed them. Lists the changes; --apply saves them. */
class SyncInvoiceSpaces extends Command
{
    protected $signature = 'invoices:sync-spaces {--apply : Save the changes}';
    protected $description = 'Show the new space on invoices of bookings that were transferred earlier (current event)';

    public function handle()
    {
        $rows = [];
        $notNamed = 0;
        DB::transaction(function () use (&$rows, &$notNamed) {
            $bookings = DB::table('booked_pavilions')->where('exhibition_year', DB::table('events')->where('event_status', 1)->value('event_id'))
                ->whereIn('transferStatus', ['APPROVED', 'APPROVED_TRANSFER'])->whereNotNull('advice_note_id')->whereNotNull('oldPavilionId')
                ->whereColumn('oldPavilionId', '!=', 'pavilionID')->orderBy('bookingID')->get();
            foreach ($bookings as $booking) {
                $change = InvoiceSpace::change($booking->advice_note_id, $booking->oldPavilionId, $booking->pavilionID);
                if (!$change) {
                    $notNamed++;
                    continue;
                }
                $rows[] = [$booking->advice_note_id, $change[0]->particular_description, $change[1]];
                if ($this->option('apply')) {
                    $change[0]->update(['particular_description' => $change[1]]);
                }
            }
        });
        $this->table(['Invoice', 'Shows now', 'Will show'], $rows);
        $this->info(count($rows) . ($this->option('apply') ? ' changes saved.' : ' changes found. Nothing saved. Add --apply to save them.'));
        $this->line("{$notNamed} transferred bookings skipped: their invoice does not name the old space.");
    }
}
