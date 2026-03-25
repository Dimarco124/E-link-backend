<?php

namespace App\Http\Controllers\Api;

class ProjectController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $projects = \App\Models\Project::where('is_active', true)->orderBy('order_index')->get();
        return response()->json(['success' => true, 'data' => $projects]);
    }

    public function show($identifier)
    {
        $query = \App\Models\Project::where('is_active', true);

        if (is_numeric($identifier)) {
            $project = $query->where('id', $identifier)->first();
        } else {
            $project = $query->where('slug', $identifier)->first();
        }

        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Projet non trouvé'], 404);
        }

        // Defense in depth: sanitize rich HTML fields before sending them to the client.
        $project->challenge = \App\Services\HtmlSanitizer::clean($project->challenge);
        $project->solution = \App\Services\HtmlSanitizer::clean($project->solution);

        return response()->json(['success' => true, 'data' => $project]);
    }
}
