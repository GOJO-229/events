<section>
    <div class="mb-3">
        <p class="text-muted mb-2">Supprimer votre compte entraînera la suppression définitive de toutes vos données. Cette action est irréversible.</p>
        <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Voulez-vous vraiment supprimer votre compte ?');">
            @csrf
            @method('delete')

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Votre mot de passe">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger">Supprimer le compte</button>
        </form>
    </div>
</section>
