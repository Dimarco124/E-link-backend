<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrack extends Model
{
    protected $fillable = [
        'badge',
        'title',
        'description',
        'target_audience',
        'image',
        'video',
        'order_index',
        'is_active',
    ];

    public function modules()
    {
        return $this->hasMany(TrainingModule::class)->orderBy('order');
    }
}
