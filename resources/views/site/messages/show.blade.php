@extends('site.layouts.app')

@section('title', 'Conversation avec ' . $otherUser->personne->prenom . ' ' . $otherUser->personne->nom . ' - Messagerie')

@section('content')
<div class="container py-3" style="margin-top: 42px; padding-top: 20px;">
    <div class="row g-3">
        <!-- Sidebar: Conversations -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm" style="height: 70vh; display: flex; flex-direction: column;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h5 class="mb-0">Conversations</h5>
                        <small class="text-muted">{{ $conversations->count() }} discussion{{ $conversations->count() > 1 ? 's' : '' }}</small>
                    </div>
                    <a href="{{ route('messages.create') }}" class="btn btn-outline-primary btn-sm" title="Nouveau message">
                        <i class="bi bi-plus-lg"></i>
                    </a>
                </div>
                <div class="list-group list-group-flush flex-grow-1 overflow-auto">
                    @forelse($conversations as $conversation)
                        <a href="{{ route('messages.show', $conversation['user']->id_user) }}"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-3 py-3 {{ $conversation['user']->id_user === $otherUser->id_user ? 'active' : '' }}">
                            <div class="flex-grow-1 min-width-0">
                                <div class="fw-semibold text-truncate">{{ $conversation['user']->personne->prenom }} {{ $conversation['user']->personne->nom }}</div>
                                <small class="text-muted text-truncate d-block">{{ Str::limit($conversation['latest_message']->subject, 45) }}</small>
                            </div>
                            @if($conversation['unread_count'] > 0)
                                <span class="badge bg-primary rounded-pill ms-2">{{ $conversation['unread_count'] }}</span>
                            @endif
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-chat-left-text" style="font-size: 1.8rem;"></i>
                            <p class="mb-0 mt-2 small">Aucune conversation.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Main: Chat Thread -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm d-flex flex-column" style="height: 70vh;">
                <!-- Chat Header -->
                <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom">
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary btn-sm d-lg-none">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                            <strong>{{ strtoupper(substr($otherUser->personne->prenom, 0, 1) . substr($otherUser->personne->nom, 0, 1)) }}</strong>
                        </div>
                        <div class="min-width-0">
                            <h6 class="mb-0 text-truncate">{{ $otherUser->personne->prenom }} {{ $otherUser->personne->nom }}</h6>
                            <small class="text-muted">{{ $otherUser->role->nom_role }}</small>
                        </div>
                    </div>
                </div>

                <!-- Messages Container -->
                <div class="flex-grow-1 overflow-auto p-3 p-md-4" id="messages-container" style="background-color: #f8f9fa;">
                    @forelse($messages as $message)
                        @php $isSender = $message->sender_id === auth()->id(); @endphp
                        <div class="d-flex {{ $isSender ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                            <div class="p-3 rounded-3 shadow-sm {{ $isSender ? 'bg-primary text-white' : 'bg-light text-dark' }}" style="max-width: 80%;">
                                @if($message->event)
                                    <div class="mb-2">
                                        <span class="badge {{ $isSender ? 'bg-light text-dark' : 'bg-secondary' }}">
                                            <i class="bi bi-calendar-event me-1"></i>{{ $message->event->titre }}
                                        </span>
                                    </div>
                                @endif
                                <div class="fw-semibold mb-1">{{ $message->subject }}</div>
                                <div class="mb-2">{{ $message->content }}</div>
                                <div class="small {{ $isSender ? 'text-white-50' : 'text-muted' }}">{{ $message->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-chat-dots" style="font-size: 2.5rem; opacity: 0.5;"></i>
                            <p class="mb-0 mt-3 small">Aucun message. Commencez une conversation !</p>
                        </div>
                    @endforelse
                </div>

                <!-- Reply Form -->
                <div class="card-footer bg-white border-top p-3 p-md-4">
                    <form action="{{ route('messages.reply', $otherUser->id_user) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="content" class="form-label small fw-semibold">Votre réponse</label>
                            <textarea name="content" id="content" rows="3" class="form-control form-control-sm" placeholder="Tapez votre message..." required></textarea>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <small class="text-muted">{{ $messages->count() }} message{{ $messages->count() > 1 ? 's' : '' }}</small>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-send-fill me-1"></i> Envoyer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('messages-container');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
});
</script>
@endsection