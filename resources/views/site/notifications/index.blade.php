@extends('site.layouts.app')

@section('title', 'Mes Notifications - Itelo Events')

@section('content')
<div class="container py-5" style="margin-top: 42px; padding-top: 20px;">
    <style>
        .notifications-header {
            border-radius: 24px;
            background: linear-gradient(135deg, #2E4DD4 0%, #3B82F6 100%);
            color: #fff;
        }
        .opacity-85 {
            opacity: .85;
        }
        .notifications-header .btn-outline-light {
            border-color: rgba(255,255,255,0.3);
            color: #fff;
        }
        .notifications-header .btn-outline-light:hover {
            background: rgba(255,255,255,0.1);
        }
        .notifications-overview {
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(226,232,240,0.8);
        }
        .notification-card {
            border-radius: 20px;
            border: 1px solid rgba(226,232,240,0.8);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .notification-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 28px 60px rgba(15, 23, 42, 0.1);
            border-color: rgba(59, 130, 246, 0.35);
        }
        .notification-item.unread {
            background: #eff6ff;
            border-color: rgba(59, 130, 246, 0.25);
        }
        .notification-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 1.2rem;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.12);
        }
        .notification-meta .title {
            font-size: 1rem;
            font-weight: 700;
            color: #111827;
        }
        .notification-meta .desc {
            color: #4b5563;
        }
        .notification-meta .meta-label {
            color: #6b7280;
        }
        .notification-actions .btn {
            min-width: 38px;
            min-height: 38px;
            padding: 0;
            border-radius: 12px;
        }
        .notification-actions .btn-outline-primary {
            color: #0f172a;
            border-color: #c7d2fe;
            background: #f8fafc;
        }
        .notification-actions .btn-outline-primary:hover {
            background: #eef2ff;
        }
        .notification-actions .btn-outline-danger {
            color: #b91c1c;
            border-color: #fecaca;
            background: #fff1f2;
        }
        .notification-actions .btn-outline-danger:hover {
            background: #fee2e2;
        }
        .notification-summary-card {
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.06);
        }
    </style>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card notifications-header shadow-sm p-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <span class="badge bg-white text-primary bg-opacity-10 text-uppercase fw-bold mb-2">Section Notifications</span>
                        <h1 class="h3 mb-2">Mes Notifications</h1>
                        <p class="mb-0 opacity-85">Suivez les informations importantes liées à vos événements et inscriptions.</p>
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button id="markAllReadBtn" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-check2-all me-1"></i> Tout marquer comme lu
                        </button>
                        <a href="{{ route('messages.index') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-chat-left-text me-1"></i> Messagerie
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4 gx-4 gy-4">
        <div class="col-lg-4">
            <div class="p-4 notification-summary-card">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="notification-icon bg-primary text-white">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <div>
                        <span class="d-block text-muted text-uppercase fw-semibold small">Notifications non lues</span>
                        <h2 class="mb-0">{{ $notifications->getCollection()->whereNull('read_at')->count() }}</h2>
                    </div>
                </div>
                <p class="mb-0 text-muted">Restez à jour sur les invitations, confirmations et rappels d'événement.</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="p-4 notification-summary-card h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                    <div>
                        <span class="d-block text-muted text-uppercase fw-semibold small">Total des notifications</span>
                        <h2 class="mb-0">{{ $notifications->total() }}</h2>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success fs-6">Dernières mises à jour</span>
                    </div>
                </div>
                <p class="mb-0 text-muted">Vous pouvez marquer les notifications comme lues ou les supprimer afin de garder votre fil propre.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="notifications-overview p-3 p-md-4">
                @forelse($notifications as $notification)
                    <div class="notification-card mb-3 p-3 p-md-4 {{ !$notification->isRead() ? 'unread' : '' }} notification-item"
                         data-notification-id="{{ $notification->id }}">
                        <div class="d-flex align-items-start gap-3">
                            <div class="notification-icon bg-{{ $notification->getColor() }} text-white">
                                <i class="bi bi-{{ $notification->getIcon() }}"></i>
                            </div>
                            <div class="flex-grow-1 notification-meta">
                                <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                                    <div>
                                        <h6 class="title mb-2">
                                            {{ $notification->getTitle() }}
                                            @if(!$notification->isRead())
                                                <span class="badge bg-primary ms-2">Nouveau</span>
                                            @endif
                                        </h6>
                                        <p class="desc mb-2">{{ $notification->message }}</p>
                                    </div>
                                    <div class="text-end text-muted small meta-label">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $notification->created_at->diffForHumans() }}
                                    </div>
                                </div>

                                @if($notification->data && isset($notification->data['event']))
                                    <div class="mt-2">
                                        <span class="badge bg-light text-dark rounded-pill">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ $notification->data['event']['titre'] ?? 'Événement' }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 notification-actions">
                            @if(!$notification->isRead())
                                <button class="btn btn-outline-primary btn-sm mark-read-btn"
                                        data-notification-id="{{ $notification->id }}"
                                        title="Marquer comme lu">
                                    <i class="bi bi-check"></i>
                                </button>
                            @endif
                            <button class="btn btn-outline-danger btn-sm delete-notification-btn"
                                    data-notification-id="{{ $notification->id }}"
                                    title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 notification-empty">
                        <div class="mb-3">
                            <i class="bi bi-bell-slash text-secondary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="text-secondary">Aucune notification</h5>
                        <p class="text-secondary mb-0">Vous n'avez pas encore reçu de notifications. Revenez bientôt pour suivre vos événements.</p>
                    </div>
                @endforelse

                @if($notifications->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.mark-read-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const notificationId = this.dataset.notificationId;
            const notificationItem = this.closest('.notification-item');

            fetch(`{{ url('/notifications') }}/${notificationId}/read`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    notificationItem.classList.remove('unread');
                    notificationItem.classList.remove('bg-light');
                    this.remove();
                    updateUnreadCount();
                }
            })
            .catch(error => console.error('Erreur:', error));
        });
    });

    document.getElementById('markAllReadBtn').addEventListener('click', function() {
        fetch('{{ route("notifications.markAllAsRead") }}', {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll('.notification-item').forEach(item => {
                    item.classList.remove('unread');
                    item.classList.remove('bg-light');
                });
                document.querySelectorAll('.mark-read-btn').forEach(btn => btn.remove());
                document.querySelectorAll('.badge').forEach(badge => {
                    if (badge.textContent === 'Nouveau') {
                        badge.remove();
                    }
                });
                updateUnreadCount();
            }
        })
        .catch(error => console.error('Erreur:', error));
    });

    document.querySelectorAll('.delete-notification-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')) {
                return;
            }

            const notificationId = this.dataset.notificationId;
            const notificationItem = this.closest('.notification-item');

            fetch(`{{ url('/notifications') }}/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    notificationItem.remove();
                    updateUnreadCount();
                }
            })
            .catch(error => {
                window.location.reload();
            });
        });
    });

    function updateUnreadCount() {
        fetch('{{ route("notifications.unreadCount") }}')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('.notification-badge');
                if (badge) {
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'inline';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            })
            .catch(error => console.error('Erreur:', error));
    }
});
</script>
@endsection