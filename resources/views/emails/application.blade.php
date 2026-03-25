<x-mail::message>
# Nouvelle candidature reçue

Une nouvelle candidature a été soumise pour le poste de : **{{ $application->position_sought ?? 'Non spécifié' }}**.

**Détails du candidat :**

- **Nom :** {{ $application->name }}
- **Email :** {{ $application->email }}
- **Téléphone :** {{ $application->phone }}
- **Poste recherché :** {{ $application->position_sought ?? 'Non spécifié' }}

**Message / Lettre de motivation :**
{{ $application->message ?? 'Aucun message fourni.' }}

@if($application->cv_path)
*Le CV est joint à cet email.*
@else
*Aucun CV n'a été joint.*
@endif

<x-mail::button :url="config('app.url') . '/admin/applications/' . $application->id">
Voir la candidature
</x-mail::button>

Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>
