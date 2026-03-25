<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroContent extends Model
{
    protected $fillable = [
        'title_part1',
        'title_part2',
        'subtitle',
        'video_path',
        'ticker_badge',
        'ticker_text',
        'is_active',
    ];

    public function stats()
    {
        return $this->hasMany(HeroStat::class, 'hero_content_id')->orderBy('order');
    }
}
