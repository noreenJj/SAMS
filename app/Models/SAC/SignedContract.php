<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SignedContract extends Model
{
    use HasFactory;

    protected $table = 'signed_contracts';
    protected $primaryKey = 'signature_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'signature_id',
        'version_id',
        'companyID',
        'userID',
        'ip_address',
        'accepted_at',
    ];

    protected $casts = [
        'accepted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->signature_id)) {
                $model->signature_id = (string) Str::uuid();
            }
        });
    }

    public function version()
    {
        return $this->belongsTo(ContractVersion::class, 'version_id', 'version_id');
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