<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HeroContent;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index()
    {
        $content = HeroContent::with('stats')->where('is_active', true)->first();
        
        return response()->json([
            'success' => true,
            'data' => $content
        ]);
    }
}
