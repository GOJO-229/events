@extends('dashboard.master')

@section('title', 'Utilisateurs')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Gestion des utilisateurs</h4>
                        </div>
                        <div class="card-body">

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <a href="{{ route('dashboard.utilisateurs.index') }}" class="btn btn-sm btn-outline-primary {{ $filterRole ? '' : 'active' }}">
                                        Tous les utilisateurs
                                    </a>
                                    <a href="{{ route('dashboard.utilisateurs.index', ['role' => 'participant']) }}" class="btn btn-sm btn-outline-secondary {{ $filterRole === 'participant' ? 'active' : '' }}">
                                        Participants
                                    </a>
                                    <a href="{{ route('dashboard.utilisateurs.index', ['role' => 'organisateur']) }}" class="btn btn-sm btn-outline-secondary {{ $filterRole === 'organisateur' ? 'active' : '' }}">
                                        Organisateurs
                                    </a>
                                </div>
                                @if($filterRole)
                                    <span class="badge badge-info align-self-center">
                                        Filtre : {{ ucfirst($filterRole) }}
                                    </span>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Rôle</th>
                                            <th>Inscrit le</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($utilisateurs as $user)
                                            <tr>
                                                <td>{{ $user->id_user }}</td>
                                                <td>
                                                    {{ $user->personne?->prenom }} {{ $user->personne?->nom }}
                                                </td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->tel ?? '—' }}</td>
                                                <td>
                                                    <span class="badge {{ $user->isAdmin() ? 'badge-danger' : 'badge-primary' }}">
                                                        {{ $user->role?->nom_role ?? '—' }}
                                                    </span>
                                                </td>
                                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                                <td>
                                                    <div class="d-flex flex-nowrap align-items-center gap-1">
                                                        <a href="{{ route('dashboard.utilisateurs.show', $user->id_user) }}"
                                                           class="btn btn-sm btn-info" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('dashboard.utilisateurs.edit', $user->id_user) }}"
                                                           class="btn btn-sm btn-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        @if(auth()->id() !== $user->id_user)
                                                            <form action="{{ route('dashboard.utilisateurs.destroy', $user->id_user) }}"
                                                                  method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Supprimer cet utilisateur ?')">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Aucun utilisateur</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="float-right">
                                {{ $utilisateurs->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
