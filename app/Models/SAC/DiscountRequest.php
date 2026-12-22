<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DiscountRequest extends Model
{
    use HasFactory;

    protected $table = 'discount_requests';
    protected $primaryKey = 'discount_request_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'discount_request_id',
        'companyID',
        'userID',
        'exhibition_year',
        'discount_type',
        'requested_amount',
        'approved_amount',
        'status',
        'reason',
        'admin_comment',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'requested_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->discount_request_id)) {
                $model->discount_request_id = (string) Str::uuid();
            }
        });
    }

    public function documents()
    {
        return $this->hasMany(DiscountDocument::class, 'discount_request_id', 'discount_request_id');
    }

    public function company()
    {
        return $this->belongsTo(\App\Models\companies::class, 'companyID', 'companyID');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'userID', 'id');
    }
}