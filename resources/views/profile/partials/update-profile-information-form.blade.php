<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show">
            Profil mis à jour avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input id="nom" name="nom" type="text" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $user->personne->nom ?? auth()->user()->personne->nom ?? '') }}" required autofocus autocomplete="nom">
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input id="prenom" name="prenom" type="text" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom', $user->personne->prenom ?? auth()->user()->personne->prenom ?? '') }}" required autocomplete="prenom">
            @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="tel" class="form-label">Téléphone</label>
            <input id="tel" name="tel" type="text" class="form-control @error('tel') is-invalid @enderror" value="{{ old('tel', $user->tel ?? auth()->user()->tel ?? '') }}" autocomplete="tel">
            @error('tel') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? auth()->user()->email) }}" required autocomplete="username">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        @if (($user ?? auth()->user()) instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! ($user ?? auth()->user())->hasVerifiedEmail())
            <div class="alert alert-warning">
                Votre adresse e-mail n'est pas vérifiée.
                <button form="send-verification" class="btn btn-link p-0 align-baseline">Renvoyer l'e-mail de vérification</button>
            </div>
            @if (session('status') === 'verification-link-sent')
                <div class="alert alert-success">Un nouveau lien de vérification a été envoyé à votre adresse e-mail.</div>
            @endif
        @endif

        <div class="d-flex align-items-center gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</section>
