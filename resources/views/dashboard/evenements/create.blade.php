@extends('dashboard.master')

@section('title', 'Créer un événement')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Créer un événement</h4>
                            <div class="card-header-action">
                                <a href="{{ route('dashboard.evenements.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                        <div class="card-body">

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('dashboard.evenements.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group row mb-4">
                                    <label for="titre" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Titre</label>
                                    <div class="col-sm-12 col-md-7">
                                        <input id="titre" name="titre" type="text" class="form-control" value="{{ old('titre') }}" required>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="description" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Description</label>
                                    <div class="col-sm-12 col-md-7">
                                        <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="lieu" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Lieu</label>
                                    <div class="col-sm-12 col-md-7">
                                        <input id="lieu" name="lieu" type="text" class="form-control" value="{{ old('lieu') }}" required>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="categories" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Catégories</label>
                                    <div class="col-sm-12 col-md-7">
                                        <select name="categories[]" id="categories" class="form-control" multiple size="5">
                                            @foreach ($categories as $categorie)
                                                <option value="{{ $categorie->id_categorie }}"
                                                    {{ in_array($categorie->id_categorie, old('categories', [])) ? 'selected' : '' }}>
                                                    {{ $categorie->libelle }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">Maintenez Ctrl ou Cmd pour sélectionner plusieurs catégories.</small>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="prix" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Prix</label>
                                    <div class="col-sm-12 col-md-7">
                                        <input id="prix" name="prix" type="number" step="0.01" min="0" class="form-control" value="{{ old('prix', 0) }}">
                                        <small class="form-text text-muted">Laissez à 0 pour un événement gratuit.</small>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="capacite" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Capacité</label>
                                    <div class="col-sm-12 col-md-7">
                                        <input id="capacite" name="capacite" type="number" min="1" class="form-control" value="{{ old('capacite') }}" placeholder="Laisser vide pour illimité">
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="date_debut" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Date de début</label>
                                    <div class="col-sm-12 col-md-7">
                                        <input id="date_debut" name="date_debut" type="datetime-local" class="form-control" value="{{ old('date_debut') }}" required>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="date_fin" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Date de fin</label>
                                    <div class="col-sm-12 col-md-7">
                                        <input id="date_fin" name="date_fin" type="datetime-local" class="form-control" value="{{ old('date_fin') }}" required>
                                    </div>
                                </div>

                                @if(auth()->user()->isAdmin())
                                <div class="form-group row mb-4">
                                    <label for="id_organisateur" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Organisateur</label>
                                    <div class="col-sm-12 col-md-7">
                                        <input type="text" name="organisateur_search" id="organisateur_search" class="form-control" placeholder="Rechercher un organisateur..." autocomplete="off">
                                        <input type="hidden" name="id_organisateur" id="id_organisateur" value="{{ old('id_organisateur', auth()->id()) }}">
                                        <datalist id="organisateurs_list">
                                            @php
                                                $tousUtilisateurs = \App\Models\Utilisateur::with(['personne', 'role'])->get();
                                            @endphp
                                            @foreach ($tousUtilisateurs as $user)
                                                <option value="{{ $user->personne->prenom }} {{ $user->personne->nom }} ({{ $user->role->nom_role }})" data-id="{{ $user->id_user }}">
                                            @endforeach
                                        </datalist>
                                        <small class="form-text text-muted">Tapez pour rechercher ou choisissez un organisateur existant</small>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="statut" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Statut</label>
                                    <div class="col-sm-12 col-md-7">
                                        <select name="statut" id="statut" class="form-control">
                                            @foreach (['Planifié', 'En cours', 'Terminé', 'Annulé'] as $s)
                                                <option value="{{ $s }}" {{ old('statut', 'Planifié') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @else
                                    <div class="form-group row mb-4">
                                        <div class="col-sm-12 col-md-7 offset-md-3">
                                            <div class="alert alert-info mb-0">
                                                <i class="bi bi-info-circle"></i>
                                                Votre événement sera soumis à la validation de l'administrateur avant publication.
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row mb-4">
                                    <label for="image" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Image de l'événement</label>
                                    <div class="col-sm-12 col-md-7">
                                        <input id="image" name="image" type="file" class="form-control" accept="image/*">
                                        <small class="form-text text-muted">Formats acceptés : JPEG, PNG, JPG, GIF. Taille maximale : 2MB</small>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <div class="col-sm-12 col-md-7 offset-md-3">
                                        <button class="btn btn-primary" type="submit">Créer l'événement</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('organisateur_search');
    const hiddenInput = document.getElementById('id_organisateur');
    const datalist = document.getElementById('organisateurs_list');

    if (searchInput && hiddenInput && datalist) {
        // Gérer la sélection dans le datalist
        searchInput.addEventListener('input', function() {
            const selectedValue = this.value;
            const options = datalist.querySelectorAll('option');

            // Trouver l'option correspondante et récupérer son data-id
            for (let option of options) {
                if (option.value === selectedValue) {
                    hiddenInput.value = option.getAttribute('data-id');
                    break;
                }
            }
        });

        // Gérer le changement de valeur
        searchInput.addEventListener('change', function() {
            const selectedValue = this.value;
            const options = datalist.querySelectorAll('option');
            let found = false;

            // Vérifier si la valeur saisie correspond à une option existante
            for (let option of options) {
                if (option.value === selectedValue) {
                    hiddenInput.value = option.getAttribute('data-id');
                    found = true;
                    break;
                }
            }

            // Si ce n'est pas une option existante, vider le champ caché
            if (!found) {
                hiddenInput.value = '';
            }
        });
    }
});
</script>
@endpush
@endsection
