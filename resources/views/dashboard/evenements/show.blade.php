@extends('dashboard.master')

@section('title', 'Détails événement')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Détails de l'événement</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item"><a href="{{ route('dashboard.evenements.index') }}">Événements</a></div>
                <div class="breadcrumb-item active">Détails</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>{{ $evenement->titre }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Titre :</strong>
                                    <p>{{ $evenement->titre }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Catégorie :</strong>
                                    <p>{{ $evenement->categorie?->libelle ?? '—' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Lieu :</strong>
                                    <p>{{ $evenement->lieu }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Capacité :</strong>
                                    <p>{{ $evenement->capacite ?? 'Illimitée' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Date de début :</strong>
                                    <p>{{ $evenement->date_debut->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Date de fin :</strong>
                                    <p>{{ $evenement->date_fin->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Statut :</strong>
                                    <p>
                                        @php
                                            $badge = match($evenement->statut) {
                                                'En attente' => 'badge-warning',
                                                'Planifié'  => 'badge-primary',
                                                'En cours'  => 'badge-success',
                                                'Terminé'   => 'badge-secondary',
                                                'Annulé'    => 'badge-danger',
                                                default     => 'badge-light',
                                            };
                                        @endphp
                                        <span class="badge {{ $badge }}">{{ $evenement->statut }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <strong>Description :</strong>
                                <p class="text-justify">{{ $evenement->description ?? '—' }}</p>
                            </div>

                            <div class="mb-4">
                                <strong>Image :</strong>
                                <div class="mt-2">
                                    <img src="{{ $evenement->image_url }}" alt="{{ $evenement->titre }}" class="img-fluid rounded" style="max-width: 100%; max-height: 400px;">
                                </div>
                            </div>
                        </div>

                        @if(auth()->user()->canSendEmails() && $evenement->inscriptions->count() > 0)
                        <div class="card mt-4">
                            <div class="card-header">
                                <h4>Envoyer une communication</h4>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('dashboard.evenements.send-email', $evenement->id_evenement) }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Sujet</label>
                                        <input type="text" class="form-control" id="subject" name="subject" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-envelope"></i> Envoyer aux {{ $evenement->inscriptions->count() }} inscrit(s)
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif

                        <div class="card-footer text-right">
                            <a href="{{ route('dashboard.evenements.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Retour
                            </a>
                            <a href="{{ route('dashboard.evenements.edit', $evenement->id_evenement) }}" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
