<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Penalty extends Model
{
    use HasFactory;

    protected $table = 'penalties';
    protected $primaryKey = 'penalty_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'penalty_id',
        'companyID',
        'bookingID',
        'event_id',
        'penalty_type',
        'custom_type',
        'description',
        'amount',
        'currency',
        'payment_reference',
        'status',
        'issued_by',
        'issued_at',
        'paid_at',
        'waived_at',
        'waiver_reason',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
        'waived_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->penalty_id)) {
                $model->penalty_id = (string) Str::uuid();
            }
            if (empty($model->issued_at)) {
                $model->issued_at = now();
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(\App\Models\companies::class, 'companyID', 'companyID');
    }

    public function event()
    {
        return $this->belongsTo(\App\Models\events::class, 'event_id', 'event_id');
    }

    public function getPenaltyTypeLabelAttribute()
    {
        $labels = [
            'LATE_PAYMENT' => 'Late Payment',
            'NO_SHOW' => 'No Show',
            'DAMAGE' => 'Damage to Property',
            'RULE_VIOLATION' => 'Rule Violation',
            'OTHER' => 'Other',
        ];
        $label = $labels[$this->penalty_type] ?? $this->penalty_type;
        if ($this->penalty_type === 'OTHER' && $this->custom_type) {
            return 'Other: ' . $this->custom_type;
        }
        return $label;
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'PENDING' => 'Pending',
            'PAID' => 'Paid',
            'WAIVED' => 'Waived',
            'CANCELLED' => 'Cancelled',
        ];
        return $labels[$this->status] ?? $this->status;
    }
}