<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwardCategory extends Model
{
     protected $table = 'awardcategories';

    protected $primaryKey = 'award_category_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'category_name',
    ];

    public function awards()
    {
        return $this->hasMany(
            Award::class,
            'award_category_id',
            'award_category_id'
        );
    }
}
