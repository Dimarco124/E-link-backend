<?php

namespace App\Http\Controllers\Api;

class TrainingController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $tracks = \App\Models\TrainingTrack::with('modules')->where('is_active', true)->orderBy('order_index')->get();
        return response()->json(['success' => true, 'data' => $tracks]);
    }
}
