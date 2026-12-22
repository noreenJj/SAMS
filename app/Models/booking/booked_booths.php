<?php

namespace App\Models\booking;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class booked_booths extends Model
{
    use HasFactory;

    protected $table = 'booked_booths';
    protected $primaryKey = 'bookingID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'bookingID',
        'boothID',
        'userID',
        'companyID',
        'exhibition_year',
        'advice_note_id',
        'booking_status',
    ];

    public function company()
    {
        return $this->belongsTo(\App\Models\companies::class, 'companyID', 'companyID');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'userID', 'id');
    }

    public function booth()
    {
        return $this->belongsTo(\App\Models\space\booths::class, 'boothID', 'boothID');
    }
}