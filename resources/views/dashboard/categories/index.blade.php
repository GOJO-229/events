@extends('dashboard.master')

@section('title', 'Catégories')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Gestion des catégories</h4>
                            <div class="card-header-action">
                                <a href="{{ route('dashboard.categories.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg"></i> Nouvelle catégorie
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

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Libellé</th>
                                            <th>Description</th>
                                            <th>Événements</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($categories as $categorie)
                                            <tr>
                                                <td>{{ $categorie->id_categorie }}</td>
                                                <td><strong>{{ $categorie->libelle }}</strong></td>
                                                <td>{{ Str::limit($categorie->description, 60, '…') }}</td>
                                                <td>
                                                    <span class="badge badge-primary">{{ $categorie->evenements_count }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('dashboard.categories.edit', $categorie->id_categorie) }}"
                                                       class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil"></i> Éditer
                                                    </a>
                                                    <form action="{{ route('dashboard.categories.destroy', $categorie->id_categorie) }}"
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Supprimer cette catégorie ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="bi bi-trash"></i> Supprimer
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune catégorie</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="float-right">
                                {{ $categories->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
