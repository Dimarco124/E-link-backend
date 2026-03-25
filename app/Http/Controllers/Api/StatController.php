<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stat;

class StatController extends Controller
{
    public function index()
    {
        $stats = Stat::where('is_active', true)->orderBy('order_index')->get();
        return response()->json(['success' => true, 'data' => $stats]);
    }
}
