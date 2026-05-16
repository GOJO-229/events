@extends('site.layouts.app')

@section('title', 'Assistant Création d\'Événement')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                🤖 Assistant Création d'Événement
            </h1>

            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <p class="text-gray-600">
                    Bienvenue dans l'assistant de création d'événement ! Je vais vous guider étape par étape pour créer votre événement.
                    Répondez aux questions ci-dessous pour commencer.
                </p>
            </div>

            <!-- Chatbot Interface -->
            <div id="chatbot-container" class="border rounded-lg p-4 bg-white min-h-96">
                <div id="chat-messages" class="space-y-4 mb-4 max-h-80 overflow-y-auto">
                    <!-- Messages will be added here -->
                </div>

                <div class="flex gap-2">
                    <input type="text" id="user-input" class="flex-1 form-control" placeholder="Tapez votre réponse..." disabled>
                    <button id="send-btn" class="btn btn-primary" disabled>Envoyer</button>
                </div>
            </div>

            <!-- Event Form (hidden initially) -->
            <div id="event-form" class="mt-6 hidden">
                <h3 class="text-lg font-semibold mb-4">Récapitulatif de votre événement</h3>
                <form action="{{ route('dashboard.evenements.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Titre</label>
                            <input type="text" name="titre" id="event-titre" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Catégorie</label>
                            <select name="id_categorie" id="event-categorie" class="form-control" required>
                                <option value="">Sélectionnez une catégorie</option>
                                @foreach(\App\Models\Categorie::all() as $categorie)
                                    <option value="{{ $categorie->id_categorie }}">{{ $categorie->libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Date de début</label>
                            <input type="datetime-local" name="date_debut" id="event-date-debut" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Date de fin</label>
                            <input type="datetime-local" name="date_fin" id="event-date-fin" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Lieu</label>
                            <input type="text" name="lieu" id="event-lieu" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Capacité</label>
                            <input type="number" name="capacite" id="event-capacite" class="form-control">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="event-description" rows="4" class="form-control" required></textarea>
                        </div>
                        <div>
                            <label class="form-label">Prix (€)</label>
                            <input type="number" step="0.01" name="prix" id="event-prix" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>
                    <div class="mt-6 flex gap-2">
                        <button type="submit" class="btn btn-success">Créer l'événement</button>
                        <button type="button" id="restart-chat" class="btn btn-secondary">Recommencer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.getElementById('chat-messages');
    const userInput = document.getElementById('user-input');
    const sendBtn = document.getElementById('send-btn');
    const eventForm = document.getElementById('event-form');
    const restartBtn = document.getElementById('restart-chat');

    let currentStep = 0;
    let eventData = {};

    const questions = [
        { key: 'titre', question: 'Quel est le titre de votre événement ?', type: 'text' },
        { key: 'description', question: 'Pouvez-vous décrire brièvement votre événement ?', type: 'textarea' },
        { key: 'date_debut', question: 'Quelle est la date et heure de début ? (format: YYYY-MM-DDTHH:MM)', type: 'datetime' },
        { key: 'date_fin', question: 'Quelle est la date et heure de fin ? (format: YYYY-MM-DDTHH:MM)', type: 'datetime' },
        { key: 'lieu', question: 'Où se déroulera l\'événement ?', type: 'text' },
        { key: 'capacite', question: 'Quelle est la capacité maximale ? (laissez vide si illimitée)', type: 'number' },
        { key: 'prix', question: 'Quel est le prix d\'inscription ? (€, laissez vide si gratuit)', type: 'number' },
        { key: 'categorie', question: 'Quelle catégorie correspond le mieux ? (1: Conférence, 2: Atelier, 3: Concert, etc.)', type: 'select' }
    ];

    function addMessage(text, isBot = true) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `flex ${isBot ? 'justify-start' : 'justify-end'}`;
        messageDiv.innerHTML = `
            <div class="bg-${isBot ? 'blue' : 'green'}-100 border border-${isBot ? 'blue' : 'green'}-200 rounded-lg p-3 max-w-xs lg:max-w-md">
                <p class="text-sm">${text}</p>
            </div>
        `;
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function startChat() {
        addMessage('Bonjour ! Je suis votre assistant pour créer un événement. Commençons !');
        setTimeout(() => askNextQuestion(), 1000);
    }

    function askNextQuestion() {
        if (currentStep < questions.length) {
            const q = questions[currentStep];
            addMessage(q.question);
            userInput.disabled = false;
            sendBtn.disabled = false;
            userInput.focus();
        } else {
            finishChat();
        }
    }

    function finishChat() {
        addMessage('Parfait ! J\'ai toutes les informations nécessaires. Voici un récapitulatif de votre événement :');
        addMessage(`Titre: ${eventData.titre}<br>Description: ${eventData.description}<br>Dates: ${eventData.date_debut} à ${eventData.date_fin}<br>Lieu: ${eventData.lieu}<br>Capacité: ${eventData.capacite || 'Illimitée'}<br>Prix: ${eventData.prix || 'Gratuit'} €`);

        // Fill form
        document.getElementById('event-titre').value = eventData.titre;
        document.getElementById('event-description').value = eventData.description;
        document.getElementById('event-date-debut').value = eventData.date_debut;
        document.getElementById('event-date-fin').value = eventData.date_fin;
        document.getElementById('event-lieu').value = eventData.lieu;
        document.getElementById('event-capacite').value = eventData.capacite;
        document.getElementById('event-prix').value = eventData.prix;
        if (eventData.categorie) {
            document.getElementById('event-categorie').value = eventData.categorie;
        }

        eventForm.classList.remove('hidden');
        userInput.disabled = true;
        sendBtn.disabled = true;
    }

    sendBtn.addEventListener('click', function() {
        const answer = userInput.value.trim();
        if (answer) {
            addMessage(answer, false);
            eventData[questions[currentStep].key] = answer;
            userInput.value = '';
            userInput.disabled = true;
            sendBtn.disabled = true;
            currentStep++;
            setTimeout(() => askNextQuestion(), 500);
        }
    });

    userInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendBtn.click();
        }
    });

    restartBtn.addEventListener('click', function() {
        currentStep = 0;
        eventData = {};
        chatMessages.innerHTML = '';
        eventForm.classList.add('hidden');
        startChat();
    });

    startChat();
});
</script>
@endsection