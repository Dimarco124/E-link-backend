<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HeroContent;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Project;
use App\Models\BlogPost;
use App\Models\CompanyValue;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'hero' => HeroContent::with('stats')->where('is_active', true)->first(),
                'services' => Service::with('items')->where('is_active', true)->orderBy('order_index')->get(),
                'stats' => Stat::where('is_active', true)->orderBy('order_index')->get(),
                'values' => CompanyValue::where('is_active', true)->orderBy('order_index')->get(),
                'projects' => Project::where('is_featured', true)->where('is_active', true)->take(6)->get(),
                'blog' => BlogPost::where('is_published', true)->latest()->take(3)->get(),
            ]
        ]);
    }
}
