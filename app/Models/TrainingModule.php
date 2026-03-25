<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingModule extends Model
{
    protected $fillable = [
        'training_track_id',
        'title',
        'detail',
        'order',
    ];

    public function trainingTrack()
    {
        return $this->belongsTo(TrainingTrack::class);
    }
}
