<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SuspensionDocument extends Model
{
    use HasFactory;

    protected $table = 'suspension_documents';
    protected $primaryKey = 'document_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'document_id',
        'suspension_id',
        'document_type',
        'document_name',
        'document_path',
        'document_mime',
        'document_size',
        'notes',
        'uploaded_by',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->document_id)) {
                $model->document_id = (string) Str::uuid();
            }
        });
    }

    public function suspension()
    {
        return $this->belongsTo(ParticipantSuspension::class, 'suspension_id', 'suspension_id');
    }
}