<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroStat extends Model
{
    protected $fillable = [
        'hero_content_id',
        'value',
        'label',
        'order',
    ];

    public function heroContent()
    {
        return $this->belongsTo(HeroContent::class);
    }
}
