@extends('dashboard.master')

@section('title', 'Événements')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                            <h4 class="mb-2 mb-md-0">
                                Liste des événements
                                @php $pendingCount = $evenements->getCollection()->where('statut', 'En attente')->count(); @endphp
                                @if($pendingCount > 0)
                                    <span class="badge badge-warning ml-2">{{ $pendingCount }} en attente</span>
                                @endif
                            </h4>
                            <div class="card-header-action">
                                <a href="{{ route('dashboard.evenements.create') }}" class="btn btn-primary btn-sm d-block d-sm-inline">
                                    <i class="bi bi-plus-lg"></i> <span class="d-none d-sm-inline">Créer un événement</span>
                                </a>
                            </div>
                        </div>
                        <div class="card-body">

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <div class="nav nav-pills mb-3 flex-column flex-sm-row" role="tablist">
                                <a class="nav-link active mb-1 mb-sm-0 me-sm-1" href="#">
                                    <i class="bi bi-list-ul d-sm-none"></i> <span class="d-none d-sm-inline">Tous</span> <span class="badge badge-white ms-1">{{ $evenements->total() }}</span>
                                </a>
                                <a class="nav-link mb-1 mb-sm-0 me-sm-1" href="#">
                                    <i class="bi bi-clock d-sm-none"></i> <span class="d-none d-sm-inline">En attente</span> <span class="badge badge-warning ms-1">{{ $evenements->getCollection()->where('statut', 'En attente')->count() }}</span>
                                </a>
                                <a class="nav-link mb-1 mb-sm-0 me-sm-1" href="#">
                                    <i class="bi bi-calendar-check d-sm-none"></i> <span class="d-none d-sm-inline">Planifiés</span> <span class="badge badge-primary ms-1">{{ $evenements->getCollection()->where('statut', 'Planifié')->count() }}</span>
                                </a>
                                <a class="nav-link mb-1 mb-sm-0 me-sm-1" href="#">
                                    <i class="bi bi-play-circle d-sm-none"></i> <span class="d-none d-sm-inline">En cours</span> <span class="badge badge-success ms-1">{{ $evenements->getCollection()->where('statut', 'En cours')->count() }}</span>
                                </a>
                                <a class="nav-link mb-1 mb-sm-0" href="#">
                                    <i class="bi bi-check-circle d-sm-none"></i> <span class="d-none d-sm-inline">Terminés</span> <span class="badge badge-secondary ms-1">{{ $evenements->getCollection()->where('statut', 'Terminé')->count() }}</span>
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th style="width: 80px;">N°</th>
                                            <th style="width: 100px;">Titre</th>
                                            <th style="width: 100px;">Categ</th>
                                            <th style="width: 100px;">Lieu</th>
                                            <th style="width: 100px;">Date</th>
                                            <th style="width: 100px;">Cap</th>
                                            <th style="width: 100px;">Statut</th>
                                            @if(auth()->user()->isAdmin())
                                                <th style="width: 100px;">Org</th>
                                            @endif
                                            <th style="width: 180px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($evenements as $evenement)
                                            <tr @if($evenement->statut === 'En attente') class="table-warning" @endif>
                                                <td>{{ $evenement->id_evenement }}</td>
                                                <td>
                                                    <strong>{{ Str::limit($evenement->titre, 30) }}</strong>
                                                    <div class="d-block d-md-none text-muted small">
                                                        {{ $evenement->categorie?->libelle ?? '—' }} • {{ $evenement->date_debut->format('d/m H:i') }}
                                                    </div>
                                                </td>
                                                <td>{{ $evenement->categorie?->libelle ?? '—' }}</td>
                                                <td>{{ Str::limit($evenement->lieu, 20) }}</td>
                                                <td>{{ $evenement->date_debut->format('d/m/Y H:i') }}</td>
                                                <td>{{ $evenement->capacite ?? '∞' }}</td>
                                                <td>
                                                    @php
                                                        $badge = match($evenement->statut) {
                                                            'En attente' => 'badge-warning',
                                                            'Planifié'   => 'badge-primary',
                                                            'En cours'   => 'badge-success',
                                                            'Terminé'    => 'badge-secondary',
                                                            'Annulé'     => 'badge-danger',
                                                            default      => 'badge-light',
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $badge }}">{{ $evenement->statut }}</span>
                                                </td>
                                                @if(auth()->user()->isAdmin())
                                                    <td>
                                                        {{ Str::limit(($evenement->organisateur?->personne?->prenom . ' ' . $evenement->organisateur?->personne?->nom), 15) }}
                                                    </td>
                                                @endif
                                                <td>
                                                    <div class="d-flex flex-nowrap align-items-center gap-1">
                                                        <a href="{{ route('dashboard.evenements.show', $evenement->id_evenement) }}" class="btn btn-sm btn-info" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('dashboard.evenements.edit', $evenement->id_evenement) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <form action="{{ route('dashboard.evenements.destroy', $evenement->id_evenement) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Supprimer cet événement ?')">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ auth()->user()->isAdmin() ? 9 : 8 }}" class="text-center">Aucun événement trouvé</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="float-right mt-3">
                                {{ $evenements->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
