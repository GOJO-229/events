@extends('dashboard.master')

@section('title', 'Statistiques des Événements')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Statistiques des Événements</h1>

        <div class="grid gap-4">
            @foreach($stats as $stat)
                <div class="border rounded-lg p-4">
                    <h3 class="text-lg font-semibold">{{ $stat['titre'] }}</h3>
                    <div class="mt-2 grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-sm text-gray-600">Inscriptions:</span>
                            <span class="font-semibold">{{ $stat['inscriptions'] }}</span>
                        </div>
                        <div>
                            <span class="text-sm text-gray-600">Capacité:</span>
                            <span class="font-semibold">{{ $stat['capacite'] ?? 'Illimitée' }}</span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-sm text-gray-600">Statut:</span>
                            <span class="font-semibold">{{ $stat['statut'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection