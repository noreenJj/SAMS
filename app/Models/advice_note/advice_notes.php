<?php

namespace App\Models\advice_note;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use App\Models\companies;
use App\Models\User;

class advice_notes extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

    public function canAdjustWithholding(): bool
    {
        return in_array($this->advice_note_status, ['UNDER_REVIEW', 'GENERATED', 'PENDING'], true)
            && !$this->sp_invoice_no && !$this->control_number && !$this->approved_at
            && $this->amount_paid == 0 && $this->total_vat_amount > 0
            && $this->total_amount + $this->with_holding_tax >= $this->total_vat_amount;
    }

    public $timestamps = false;

    protected $primaryKey = 'advice_note_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'advice_note_id', 'company_id', 'user_id', 'exhibition_year', 'advice_note_status', 'accountant_id',
        'advice_note_description', 'advice_note_deadline', 'event', 'vat', 'invoice_type', 'approved_at', 'rejection_comment',
        'control_number', 'total_amount', 'amount_paid', 'balance', 'currency', 'sp_invoice_no', 'total_vat_amount', 'new_deadline', 'endorsement_attachment',
        'discount', 'discount_reasons', 'discount_attachment', 'initially_assessed_by', 'finally_assessed_by', 'rejection_reasons',
        'change_currency', 'exchange_rate', 'notification_date', 'payment_mode', 'discountAmount',
        'wht_rate', 'wht_amount', 'net_payable', 'wht_certificate_path', 'wht_status', 'with_holding_tax',
    ];

    protected $casts = [
        'advice_note_created_at' => 'datetime',
        'approved_at' => 'datetime',
        'notification_date' => 'datetime',
        'total_amount' => 'float',
        'discount' => 'float',
        'discountAmount' => 'float',
        'exchange_rate' => 'float',
        'with_holding_tax' => 'float',
    ];

    /**
     * Get the company that owns the advice note.
     */
    public function company()
    {
        return $this->belongsTo(companies::class, 'company_id', 'companyID');
    }

    /**
     * Get the user that owns the advice note.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}