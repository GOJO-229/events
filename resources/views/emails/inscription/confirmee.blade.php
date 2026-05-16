<x-mail::message>
# Inscription confirmée

Bonjour **{{ $utilisateur->personne?->prenom }} {{ $utilisateur->personne?->nom }}**,

Votre inscription à l'événement suivant a bien été enregistrée :

<x-mail::panel>
**{{ $evenement->titre }}**

📅 Du {{ $evenement->date_debut->format('d/m/Y à H:i') }} au {{ $evenement->date_fin->format('d/m/Y à H:i') }}

📍 {{ $evenement->lieu }}

@if($evenement->categorie)
🏷️ Catégorie : {{ $evenement->categorie->libelle }}
@endif
</x-mail::panel>

@if($evenement->prix > 0)
Votre inscription est actuellement **{{ $inscription->statut }}**. Vous devez finaliser le paiement pour confirmer votre participation.
@else
Votre inscription est confirmée et votre billet est disponible dans votre espace personnel.
@endif

@if($inscription->statut === 'Confirmée')
<x-mail::panel>
Billet QR :

`{{ $inscription->qr_token }}`
</x-mail::panel>
@endif

Vous pouvez consulter toutes vos inscriptions en cliquant sur le bouton ci-dessous.

<x-mail::button :url="route('inscriptions.mes')">
Mes inscriptions
</x-mail::button>

À bientôt,
{{ config('app.name') }}
</x-mail::message>
