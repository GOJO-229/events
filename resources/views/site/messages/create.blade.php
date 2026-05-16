@extends('site.layouts.app')

@section('title', 'Nouveau message - Messagerie')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h5 mb-1">Nouveau message</h1>
                        <p class="text-muted mb-0">Envoyez un message avec un contexte d'événement si nécessaire.</p>
                    </div>
                    <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary btn-sm">Retour</a>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('messages.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="receiver_id" class="form-label">Destinataire</label>
                            <select name="receiver_id" id="receiver_id" class="form-select" required>
                                <option value="">-- Choisissez un destinataire --</option>
                                @foreach($recipients as $recipient)
                                    <option value="{{ $recipient->id_user }}" {{ (isset($userId) && $userId == $recipient->id_user) ? 'selected' : '' }}>
                                        {{ $recipient->personne->prenom }} {{ $recipient->personne->nom }} ({{ $recipient->role->nom_role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="event_id" class="form-label">Événement concerné (optionnel)</label>
                            <select name="event_id" id="event_id" class="form-select">
                                <option value="">-- Aucun événement spécifique --</option>
                                @if(isset($selectedEvent))
                                    <option value="{{ $selectedEvent->id_evenement }}" selected>{{ $selectedEvent->titre }}</option>
                                @endif
                            </select>
                            <div class="form-text">Sélectionnez un événement pour donner du contexte à votre message.</div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Sujet</label>
                            <input type="text" name="subject" id="subject" class="form-control" placeholder="Sujet de votre message" required>
                        </div>

                        <div class="mb-4">
                            <label for="content" class="form-label">Message</label>
                            <textarea name="content" id="content" rows="6" class="form-control" placeholder="Tapez votre message..." required></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send-fill me-1"></i>Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection