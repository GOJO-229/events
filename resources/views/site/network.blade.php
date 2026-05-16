@extends('site.layouts.app')

@section('title', 'Réseau - ' . $evenement->titre)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Réseau des Participants - {{ $evenement->titre }}</h1>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse($autresParticipants as $participant)
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold">{{ $participant->prenom }} {{ $participant->nom }}</h3>
                    <p class="text-sm text-gray-600">{{ $participant->email }}</p>
                    @if($participant->tel)
                        <p class="text-sm text-gray-600">{{ $participant->tel }}</p>
                    @endif
                </div>
            @empty
                <p class="text-gray-500 col-span-full">Aucun autre participant trouvé.</p>
            @endforelse
        </div>

        <div class="mt-6">
            <a href="{{ route('site.evenements.show', $evenement->id_evenement) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Retour à l'événement
            </a>
        </div>
    </div>
</div>
@endsection