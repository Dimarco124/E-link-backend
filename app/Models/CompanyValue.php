<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyValue extends Model
{
    protected $fillable = [
        'num',
        'icon_name',
        'title',
        'desc',
        'order_index',
        'is_active',
    ];
}
