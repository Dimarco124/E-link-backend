<x-mail::message>
# Nouveau message de contact

Vous avez reçu un nouveau message depuis le formulaire de contact du site E-Link.

**Nom :** {{ $lead->name }}  
**Email :** {{ $lead->email }}  
**Entreprise :** {{ $lead->company ?? 'Non spécifiée' }}  
**Sujet :** {{ $lead->subject ?? 'Sans objet' }}

**Message :**  
{{ $lead->message }}

<x-mail::button :url="config('app.url') . '/admin/contact-leads/' . $lead->id">
Voir dans le panel admin
</x-mail::button>

Merci,<br>
{{ config('app.name') }}
</x-mail::message>
