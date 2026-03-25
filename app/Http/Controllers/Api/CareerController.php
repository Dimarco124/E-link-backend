<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobOffer;
use App\Models\Application;
use App\Mail\ApplicationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

use App\Http\Requests\ApplyRequest;

class CareerController extends Controller
{
    public function index()
    {
        $jobs = JobOffer::where('is_active', true)->get();
        return response()->json([
            'success' => true,
            'data' => $jobs
        ]);
    }

    public function show($id)
    {
        $job = JobOffer::find($id);
        if (!$job) {
            return response()->json([
                'success' => false,
                'message' => 'Offre non trouvée.'
            ], 404);
        }

        // Defense in depth: sanitize rich HTML fields before returning them.
        $job->description = \App\Services\HtmlSanitizer::clean($job->description);
        $job->requirements = \App\Services\HtmlSanitizer::clean($job->requirements);

        return response()->json([
            'success' => true,
            'data' => $job
        ]);
    }

    public function apply(ApplyRequest $request)
    {
        try {
            $cvPath = null;
            if ($request->hasFile('cv')) {
                // Store CV privately (do not expose as /storage publicly)
                $cvPath = $request->file('cv')->store('applications/cvs', 'local');
            }

            $application = Application::create([
                'job_offer_id' => $request->job_offer_id, // Allow null for spontaneous
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'position_sought' => $request->position_sought ?? $request->position, // Map position from front
                'message' => $request->message,
                'cv_path' => $cvPath,
                'status' => 'pending',
            ]);

            // Envoyer l'email au service recrutement
            Mail::to(config('mail.recruitment_address', 'recrutement@e-link.ci'))->send(new ApplicationMail($application));

            return response()->json([
                'success' => true,
                'message' => 'Candidature envoyée avec succès.',
                'data' => $application
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue : ' . $e->getMessage()
            ], 500);
        }
    }
}
