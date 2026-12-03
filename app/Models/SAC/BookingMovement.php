<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\space\booths;
use App\Models\space\pavilions;

class BookingMovement extends Model
{
    use HasFactory;

    protected $table = 'booking_movements';
    protected $primaryKey = 'movement_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'movement_id',
        'bookingID',
        'companyID',
        'from_location',
        'to_location',
        'from_type',
        'to_type',
        'movement_type',
        'reason',
        'moved_by',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->movement_id)) {
                $model->movement_id = (string) Str::uuid();
            }
            if (empty($model->created_at)) {
                $model->created_at = now();
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(\App\Models\companies::class, 'companyID', 'companyID');
    }

    /**
     * Badilisha from_location UUID kuwa jina la booth/pavilion
     */
    public function getFromLocationNameAttribute()
    {
        if (!$this->from_location) {
            return null;
        }

        if ($this->from_type === 'BOOTH') {
            $booth = booths::find($this->from_location);
            return $booth ? ($booth->boothNo ?? $this->from_location) : $this->from_location;
        }

        if ($this->from_type === 'PAVILION') {
            $pav = pavilions::find($this->from_location);
            return $pav ? ($pav->pavilionName ?? $this->from_location) : $this->from_location;
        }

        return $this->from_location;
    }

    /**
     * Badilisha to_location UUID kuwa jina la booth/pavilion
     */
    public function getToLocationNameAttribute()
    {
        if (!$this->to_location) {
            return null;
        }

        if ($this->to_type === 'BOOTH') {
            $booth = booths::find($this->to_location);
            return $booth ? ($booth->boothNo ?? $this->to_location) : $this->to_location;
        }

        if ($this->to_type === 'PAVILION') {
            $pav = pavilions::find($this->to_location);
            return $pav ? ($pav->pavilionName ?? $this->to_location) : $this->to_location;
        }

        return $this->to_location;
    }
}