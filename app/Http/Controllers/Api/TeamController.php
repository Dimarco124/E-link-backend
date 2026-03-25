<?php

namespace App\Http\Controllers\Api;

class TeamController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $team = \App\Models\TeamMember::where('is_active', true)->orderBy('order_index')->get();
        return response()->json(['success' => true, 'data' => $team]);
    }
}
