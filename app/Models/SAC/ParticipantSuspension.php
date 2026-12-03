<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ParticipantSuspension extends Model
{
    use HasFactory;

    protected $table = 'participant_suspensions';
    protected $primaryKey = 'suspension_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'suspension_id',
        'companyID',
        'userID',
        'exhibition_year',
        'reason',
        'description',
        'start_date',
        'end_date',
        'status',
        'suspended_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->suspension_id)) {
                $model->suspension_id = (string) Str::uuid();
            }
        });
    }

    public function documents()
    {
        return $this->hasMany(SuspensionDocument::class, 'suspension_id', 'suspension_id');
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