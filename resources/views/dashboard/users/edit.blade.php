@extends('dashboard.master')

@section('title', 'Modifier le rôle')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Modifier le rôle de {{ $utilisateur->personne?->prenom }} {{ $utilisateur->personne?->nom }}</h4>
                            <div class="card-header-action">
                                <a href="{{ route('dashboard.utilisateurs.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="bi bi-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('dashboard.utilisateurs.update', $utilisateur->id_user) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" class="form-control" value="{{ $utilisateur->email }}" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="id_role">Rôle <span class="text-danger">*</span></label>
                                    <select id="id_role" name="id_role"
                                            class="form-control @error('id_role') is-invalid @enderror">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id_role }}"
                                                {{ $utilisateur->id_role == $role->id_role ? 'selected' : '' }}>
                                                {{ $role->nom_role }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-floppy"></i> Mettre à jour
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
