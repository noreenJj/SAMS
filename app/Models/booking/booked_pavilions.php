<?php

namespace App\Models\booking;

use Illuminate\Database\Eloquent\Builder;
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
    public const ACTIVE = 'ACTIVE';
    public const ON_HOLD = 'ON_HOLD';
    public const RELEASED = 'RELEASED';

    public $timestamps=false;
    protected $primaryKey='bookingID';
    public $incrementing=false;
    protected $keyType='string';
    public $fillable=[
        'bookingID','companyID','userID','pavilionID','booking_status','exhibition_year','advice_note_id'
        ,'transferStatus','oldPavilionId','transferredBy','transferApprovedBy','transferReasons'
    ];

    /**
     * A released booking no longer occupies its space, but its row stays as history.
     * Hiding it here means every "is this space taken?" query gets this right by default.
     */
    protected static function booted()
    {
        static::addGlobalScope('notReleased', function (Builder $query) {
            $query->where('booked_pavilions.booking_status', '!=', self::RELEASED);
        });
    }

    public function scopeWithReleased($query)
    {
        return $query->withoutGlobalScope('notReleased');
    }
}
