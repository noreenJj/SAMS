<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ContractSignature extends Model
{
    use HasFactory;

    protected $table = 'contract_signatures';
    protected $primaryKey = 'signature_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'signature_id',
        'version_id',
        'companyID',
        'userID',
        'signer_name',
        'signer_position',
        'ip_address',
        'signature_path',
        'signature_data',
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