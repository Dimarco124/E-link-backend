<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactLead;
use App\Mail\ContactLeadMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $lead = ContactLead::create([
                'name' => $request->name,
                'email' => $request->email,
                'company' => $request->company,
                'subject' => $request->subject,
                'message' => $request->message,
                'status' => 'new',
            ]);

            // Envoyer l'email au service contact
            Mail::to(config('mail.contact_address', 'contact@e-link.ci'))->send(new ContactLeadMail($lead));

            return response()->json([
                'success' => true,
                'message' => 'Message envoyé avec succès.',
                'data' => $lead
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'envoi du message : ' . $e->getMessage()
            ], 500);
        }
    }
}
