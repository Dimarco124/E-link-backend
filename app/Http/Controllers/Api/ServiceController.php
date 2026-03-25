<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('items')->where('is_active', true)->orderBy('order_index')->get();
        
        return response()->json([
            'success' => true,
            'data' => $services
        ]);
    }
}
