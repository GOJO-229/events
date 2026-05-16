@extends('dashboard.master')

@section('title', 'Modifier la catégorie')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Modifier : {{ $categorie->libelle }}</h4>
                            <div class="card-header-action">
                                <a href="{{ route('dashboard.categories.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="bi bi-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('dashboard.categories.update', $categorie->id_categorie) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="libelle">Libellé <span class="text-danger">*</span></label>
                                    <input type="text" id="libelle" name="libelle"
                                           class="form-control @error('libelle') is-invalid @enderror"
                                           value="{{ old('libelle', $categorie->libelle) }}" required>
                                    @error('libelle')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea id="description" name="description" rows="4"
                                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $categorie->description) }}</textarea>
                                    @error('description')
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
