<?php

namespace App\Models\booking;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class booked_pavilions extends Model
{
    use HasFactory;

    protected $table = 'booked_pavilions';
    protected $primaryKey = 'bookingID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'bookingID',
        'userID',
        'companyID',
        'pavilionID',
        'exhibition_year',
        'advice_note_id',
        'transferStatus',
        'oldPavilionId',
        'transferredBy',
        'transferApprovedBy',
        'transferReasons',
    ];

    public function company()
    {
        return $this->belongsTo(\App\Models\companies::class, 'companyID', 'companyID');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'userID', 'id');
    }

    public function pavilion()
    {
        return $this->belongsTo(\App\Models\space\pavilions::class, 'pavilionID', 'pavilionID');
    }
}