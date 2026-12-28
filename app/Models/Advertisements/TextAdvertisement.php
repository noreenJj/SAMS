<?php

namespace App\Models\Advertisements;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use OwenIt\Auditing\Contracts\Auditable;

class TextAdvertisement extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

    public $timestamps = false;

    protected $table = 'text_advertisements';
    protected $primaryKey = 'advertisement_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'advertisement_id',
        'advertisement_title',
        'advertisement_link',
        'advertising_days',
        'status',
        'slidingImage',
        'imageDescription',
        // New fields
        'company_id',
        'user_id',
        'package_type',
        'amount_paid',
        'payment_status',
        'payment_reference',
        'paid_at',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'starts_at',
        'ends_at',
        'views_count',
        'clicks_count',
        'category',
        'region',
        'contact_email',
        'contact_phone',
    ];

    protected $casts = [
        'paid_at'      => 'datetime',
        'approved_at'  => 'datetime',
        'starts_at'    => 'datetime',
        'ends_at'      => 'datetime',
        'amount_paid'  => 'decimal:2',
        'views_count'  => 'integer',
        'clicks_count' => 'integer',
        'status'       => 'integer',
    ];

    /** Only ads live on the homepage (approved/live + within date window). */
    public function scopeLive(Builder $q): Builder
    {
        return $q->where('status', 1)
            ->where(function (Builder $w) {
                $w->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $w) {
                $w->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    /** Live + premium/featured package. */
    public function scopeFeatured(Builder $q): Builder
    {
        return $q->live()
            ->whereNotNull('approved_at')
            ->whereIn('package_type', ['featured', 'premium']);
    }

    public function getAdvertChannelLabelAttribute(): string
    {
        if ((int) $this->status === 2) {
            return 'SabaSaba App advert';
        }
        if ((int) $this->status === 1) {
            return 'Portal advert';
        }

        return '—';
    }

    public function getImageUrlAttribute(): ?string
    {
        $img = $this->slidingImage;
        if (!$img) return null;
        if (preg_match('/^https?:\/\//i', $img)) return $img;
        if (file_exists(public_path($img))) return asset($img);
        if (file_exists(public_path('storage/' . $img))) return asset('storage/' . ltrim($img, '/'));
        if (file_exists(storage_path('app/public/' . $img))) return asset('storage/' . ltrim($img, '/'));
        return asset($img); // trust the path as-is
    }
}