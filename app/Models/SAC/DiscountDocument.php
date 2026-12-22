<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DiscountDocument extends Model
{
    use HasFactory;

    protected $table = 'discount_documents';
    protected $primaryKey = 'document_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'document_id',
        'discount_request_id',
        'document_type',
        'document_name',
        'document_path',
        'document_mime',
        'document_size',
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

    public function discountRequest()
    {
        return $this->belongsTo(DiscountRequest::class, 'discount_request_id', 'discount_request_id');
    }
}