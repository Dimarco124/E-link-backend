<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'short_desc',
        'desc',
        'long_desc',
        'icon',
        'icon_name',
        'image',
        'color',
        'order_index',
        'is_active',
    ];

    public function items()
    {
        return $this->hasMany(ServiceItem::class)->orderBy('order');
    }
}
