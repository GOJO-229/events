@extends('site.layouts.app')

@section('title', 'Billet - ' . $inscription->evenement->titre)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-lg p-6 border-2 border-gray-200">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Billet d'Inscription</h1>
            <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-lg flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                </svg>
            </div>
        </div>

        <div class="space-y-4">
            <div class="border-b pb-2">
                <h3 class="font-semibold text-lg text-gray-800">{{ $inscription->evenement->titre }}</h3>
                <p class="text-sm text-gray-600">{{ $inscription->evenement->description }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-700">Date:</span>
                    <p class="text-gray-600">{{ $inscription->evenement->date_debut->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Lieu:</span>
                    <p class="text-gray-600">{{ $inscription->evenement->lieu }}</p>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Participant:</span>
                    <p class="text-gray-600">{{ $user->personne->prenom }} {{ $user->personne->nom }}</p>
                </div>
                <div>
                    <span class="font-medium text-gray-700">ID Inscription:</span>
                    <p class="text-gray-600">#{{ $inscription->id_inscription }}</p>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Statut:</span>
                    <p class="text-gray-600">{{ $inscription->statut }}</p>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Prix:</span>
                    <p class="text-gray-600">{{ $inscription->evenement->price_label }}</p>
                </div>
            </div>

            @if(isset($qrSvg))
                <div class="mt-4 text-center">
                    <div class="inline-block bg-white p-4 rounded-lg border border-gray-200">
                        {!! $qrSvg !!}
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Scannez ce QR code pour accéder à votre billet.</p>
                </div>
            @endif

            <div class="mt-6 pt-4 border-t">
                <p class="text-xs text-gray-500 text-center">
                    Inscrit le {{ $inscription->date_inscription->format('d/m/Y à H:i') }}
                </p>
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <button onclick="window.print()" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 text-sm">
                Imprimer
            </button>
            <a href="{{ route('inscriptions.mes') }}" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 text-sm text-center">
                Retour
            </a>
        </div>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    .container, .container * { visibility: visible; }
    .container { position: absolute; left: 0; top: 0; width: 100%; }
}
</style>
@endsection