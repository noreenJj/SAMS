<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CertificateTemplate extends Model
{
    use HasFactory;

    protected $table = 'certificate_templates';
    protected $primaryKey = 'template_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'template_id',
        'exhibition_year',
        'certificate_type',
        'template_name',
        'template_path',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->template_id)) {
                $model->template_id = (string) Str::uuid();
            }
        });
    }

    public function issuedCertificates()
    {
        return $this->hasMany(IssuedCertificate::class, 'template_id', 'template_id');
    }
}