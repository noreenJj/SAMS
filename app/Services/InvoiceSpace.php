<?php

namespace App\Services;

use App\Models\advice_note\particulars;
use Illuminate\Support\Facades\DB;

/**
 * Keeps the space named on an invoice's Space Fee line in step with an approved transfer.
 * Only the name changes: quantity, price, totals and control number stay as billed.
 */
class InvoiceSpace
{
    public static function label(?string $spaceId): ?string
    {
        return DB::table('booths')->where('boothID', $spaceId)->value('boothNo')
            ?? DB::table('pavilions')->where('pavilionID', $spaceId)->value('pavilionName');
    }

    /** Returns [line, new text], or null when no line on the invoice names the old space. */
    public static function change(?string $invoiceId, ?string $from, ?string $to): ?array
    {
        $old = trim((string) self::label($from));
        $new = trim((string) self::label($to));
        if (!$invoiceId || $old === '' || $new === '' || $old === $new) {
            return null;
        }
        foreach (particulars::where('advice_note_id', $invoiceId)->where('particular_name', 'Space Fee')->get() as $line) {
            $text = trim((string) $line->particular_description);
            // A name can contain a comma itself, so try the whole text before splitting it.
            $names = $text === $old ? [$old] : array_map('trim', explode(',', $text));
            $at = array_search($old, $names, true);
            if ($at !== false) {
                $names[$at] = $new; // one name only: each booking accounts for one space

                return [$line, implode(', ', $names)];
            }
        }

        return null;
    }

    public static function move(?string $invoiceId, ?string $from, ?string $to): bool
    {
        $change = self::change($invoiceId, $from, $to);

        return $change ? $change[0]->update(['particular_description' => $change[1]]) : false;
    }
}
