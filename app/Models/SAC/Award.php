<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Award extends Model
{
    use HasFactory;

    protected $table = 'awards';

    protected $primaryKey = 'award_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'award_id',
        'companyID',
        'award_category_id',
        'userID',
        'exhibition_year',
        'award_name',
        'award_position',
        'award_description',
        'certificate_path',
        'award_photo_path',
        'created_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->award_id)) {
                $model->award_id = (string) Str::uuid();
            }
        });
    }

    public function awardCategory()
    {
        return $this->belongsTo(
            AwardCategory::class,
            'award_category_id',
            'award_category_id'
        );
    }

    public function company()
    {
        return $this->belongsTo(
            \App\Models\companies::class,
            'companyID',
            'companyID'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'userID',
            'id'
        );
    }
}