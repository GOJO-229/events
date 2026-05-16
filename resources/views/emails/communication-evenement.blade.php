<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $evenement->titre }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #2563eb;">{{ $evenement->titre }}</h1>

        <div style="background-color: #f8fafc; padding: 15px; border-radius: 5px; margin: 20px 0;">
            {!! nl2br(e($messageContent)) !!}
        </div>

        <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; margin-top: 20px;">
            <h3>Détails de l'événement :</h3>
            <p><strong>Date :</strong> {{ $evenement->date_debut->format('d/m/Y à H:i') }}</p>
            <p><strong>Lieu :</strong> {{ $evenement->lieu }}</p>
            @if($evenement->description)
                <p><strong>Description :</strong> {{ $evenement->description }}</p>
            @endif
        </div>

        <div style="margin-top: 30px; padding-top: 15px; border-top: 1px solid #e5e7eb; color: #6b7280; font-size: 12px;">
            <p>Cet email a été envoyé automatiquement depuis la plateforme d'événements.</p>
        </div>
    </div>
</body>
</html>