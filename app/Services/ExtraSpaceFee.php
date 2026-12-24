<?php

namespace App\Services;

use App\Models\advice_note\advice_notes;
use App\Models\booking\booked_pavilions;
use App\Models\booking\BookingMovement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** What a booking has been billed for its moves to dearer spaces. Billed is not the same as paid. */
class ExtraSpaceFee
{
    /** An invoice in one of these states will never be paid, so it covers nothing. */
    public const DEAD = ['CANCELED', 'CANCELLED', 'REJECTED'];

    /**
     * The space price billed so far, before VAT: the price before the first charged move, plus every
     * extra invoice that still stands. Null when no move was ever priced.
     */
    public static function billed(string $bookingId): ?float
    {
        $moves = BookingMovement::where('booking_id', $bookingId)->where('action', 'TRANSFER_APPROVED')
            ->whereNotNull('space_fee_covered')->orderBy('created_at')->orderBy('space_fee_covered')->get();
        if ($moves->isEmpty()) {
            return null;
        }
        $dead = DB::table('advice_notes')->whereIn('advice_note_id', $moves->pluck('extra_invoice_id')->filter())
            ->whereIn('advice_note_status', self::DEAD)->pluck('advice_note_id');

        return round($moves->first()->space_fee_covered - $moves->first()->extra_amount
            + $moves->whereNotIn('extra_invoice_id', $dead)->sum('extra_amount'), 2);
    }

    public static function hasCancelled(?string $bookingId): bool
    {
        return DB::table('booking_movements')->join('advice_notes', 'booking_movements.extra_invoice_id', '=', 'advice_notes.advice_note_id')
            ->where('booking_movements.booking_id', $bookingId)->whereIn('advice_notes.advice_note_status', self::DEAD)->exists();
    }

    /**
     * What the original invoice charged for this booking's space, before VAT and in the space's own currency.
     * Rates change in Space Settings, so today's price does not say what the client was billed.
     * Null when the invoice does not tell.
     */
    public static function onOriginalInvoice(booked_pavilions $booking, ?string $spaceId, float $size, string $currency): ?float
    {
        $id = $booking->advice_note_id;
        $lines = DB::table('particulars')->where('advice_note_id', $id)->where('particular_name', 'Space Fee')->get();
        $alone = booked_pavilions::withReleased()->where('advice_note_id', $id)->count() === 1;

        if ($alone && $lines->count() === 1) {
            $line = $lines->first();
            $amount = (float) $line->particular_quantity * (float) $line->cost_for_one_particular;
        } else {
            $line = InvoiceSpace::line($id, $spaceId, $size) ?? ($lines->count() === 1 ? $lines->first() : null);
            $amount = $line ? $size * (float) $line->cost_for_one_particular : 0;
        }
        if ($amount <= 0) {
            return null;
        }
        if ($line->type_of_currency === $currency) {
            return round($amount, 2);
        }
        // A USD space can be invoiced in TZS at the rate written on the invoice.
        $exchange = (float) advice_notes::where('advice_note_id', $id)->value('exchange_rate');

        return $exchange > 1 && $currency === 'USD' && $line->type_of_currency === 'TZS' ? round($amount / $exchange, 2) : null;
    }

    /** Extra invoices that still stand, with what is unpaid on each (VAT included), grouped by booking. */
    public static function invoices($bookingIds): Collection
    {
        return DB::table('booking_movements')
            ->join('advice_notes', 'booking_movements.extra_invoice_id', '=', 'advice_notes.advice_note_id')
            ->whereIn('booking_movements.booking_id', $bookingIds)
            ->whereNotIn('advice_notes.advice_note_status', self::DEAD)
            ->get(['booking_movements.booking_id', 'advice_notes.advice_note_id', 'advice_notes.currency',
                'advice_notes.total_amount', 'advice_notes.amount_paid'])
            ->each(function ($invoice) {
                $invoice->due = max(round((float) $invoice->total_amount - (float) $invoice->amount_paid, 2), 0);
            })
            ->groupBy('booking_id');
    }
}
