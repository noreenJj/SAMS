<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WithholdingTaxRule extends Model
{
    use HasFactory;

    protected $table = 'withholding_tax_rules';
    protected $primaryKey = 'rule_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'rule_id',
        'name',
        'client_type',
        'client_category',
        'wht_rate',
        'wht_type',
        'wht_fixed_amount',
        'applies_to',
        'is_active',
        'description',
        'created_by',
        'effective_from',
    ];

    protected $casts = [
        'wht_rate' => 'decimal:2',
        'wht_fixed_amount' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_from' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->rule_id)) {
                $model->rule_id = (string) Str::uuid();
            }
        });
    }

    /**
     * Calculate WHT for a given gross amount.
     */
    public function calculateWht($grossAmount)
    {
        if ($this->wht_type === 'FIXED') {
            return min($this->wht_fixed_amount, $grossAmount);
        }

        return round($grossAmount * ($this->wht_rate / 100), 2);
    }

    /**
     * Calculate net payable after WHT.
     */
    public function calculateNetPayable($grossAmount)
    {
        return $grossAmount - $this->calculateWht($grossAmount);
    }
}