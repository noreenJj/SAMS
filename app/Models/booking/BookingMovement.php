<?php

namespace App\Models\booking;

use Illuminate\Database\Eloquent\Model;

/** One step in a booking's history: held, reinstated, released or transferred. Never edited. */
class BookingMovement extends Model
{
    public const NEXT_SEASON = 'NEXT_SEASON';

    public const REASONS = [
        'RULE_BREACH' => 'Breach of participation rules',
        'SPACE_GIVEN_UP' => 'Exhibitor gave up the space',
        self::NEXT_SEASON => 'Exhibitor moving to the next fair (by letter)',
        'OTHER' => 'Other',
    ];

    public const HOLD_NOTE = 'This space stays blocked, and no one else can book it until it is released or reinstated. The invoice does not change. This does not cancel the exhibitor\'s badges or stickers.';

    // Shown on the hold form for the selected reason, so staff see what this hold leads to.
    public const REASON_NOTES = [
        'RULE_BREACH' => 'This space stays blocked while SAC decides. If the breach is confirmed and the space is released, TanTrade keeps the payment and there is no refund. This does not cancel the exhibitor\'s badges or stickers, so they must be withdrawn by hand if the exhibitor should not enter.',
        'SPACE_GIVEN_UP' => 'This space stays blocked until a second officer releases it for another client. TanTrade keeps the payment and there is no refund. The exhibitor\'s badges and stickers are not cancelled.',
        self::NEXT_SEASON => 'This space stays blocked until a second officer releases it. Record the reference of the exhibitor\'s letter. Only the space fee moves, for the next fair only, with no refund. SAMS does not record the amount to carry over yet, so keep a separate record for now.',
        'OTHER' => self::HOLD_NOTE,
    ];

    public $timestamps = false;
    protected $primaryKey = 'movement_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $casts = ['created_at' => 'datetime'];
    protected $fillable = [
        'movement_id', 'booking_id', 'action', 'from_status', 'to_status', 'from_space', 'to_space', 'space_fee_covered', 'currency', 'extra_amount', 'extra_invoice_id', 'reason_type',
        'reason', 'reference', 'done_by',
    ];
}
