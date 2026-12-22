<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class IssuedCertificate extends Model
{
    use HasFactory;

    protected $table = 'issued_certificates';
    protected $primaryKey = 'certificate_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'certificate_id',
        'template_id',
        'companyID',
        'userID',
        'exhibition_year',
        'certificate_type',
        'certificate_number',
        'verification_code',
        'file_path',
        'status',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->certificate_id)) {
                $model->certificate_id = (string) Str::uuid();
            }
        });
    }

    public function template()
    {
        return $this->belongsTo(CertificateTemplate::class, 'template_id', 'template_id');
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