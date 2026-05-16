# 🔐 Système de Rôles et Permissions - Itelo Events

## Vue d'ensemble

Le système de rôles est basé sur 3 rôles principaux :
- **Administrateur (Admin)** : Accès complet à la plateforme
- **Organisateur** : Gestion de ses propres événements
- **Participant** : Accès aux événements publics et inscription

---

## 👨‍💼 ADMINISTRATEUR - Droits et Accès

### 1. **Gestion des Événements**
- ✅ Créer, éditer, supprimer **TOUS** les événements
- ✅ Valider/rejeter les événements en attente
- ✅ Changer le statut d'un événement (En attente → Planifié → En cours → Terminé/Annulé)
- ✅ Modifier l'organisateur d'un événement
- ✅ Voir les statistiques globales des événements

**Contrôleur** : `app/Http/Controllers/Dashboard/EvenementController.php`
**Middleware** : `admin` (routes protégées)

### 2. **Gestion des Utilisateurs**
- ✅ Voir la liste complète de tous les utilisateurs
- ✅ Voir les détails d'un utilisateur (inscription, historique)
- ✅ Modifier le rôle d'un utilisateur (Admin → Organisateur → Participant)
- ✅ Supprimer un utilisateur

**Contrôleur** : `app/Http/Controllers/Dashboard/UtilisateurController.php`
**Middleware** : `admin` (routes protégées)
**Permission Check** : `canManageAllUserRoles()`

### 3. **Gestion des Catégories**
- ✅ Créer une nouvelle catégorie
- ✅ Éditer une catégorie existante
- ✅ Supprimer une catégorie
- ✅ Voir tous les événements par catégorie

**Contrôleur** : `app/Http/Controllers/Dashboard/CategorieController.php`
**Middleware** : `admin` (routes protégées)

### 4. **Logs d'Audit**
- ✅ Accéder à l'historique complet des actions
- ✅ Voir qui a fait quoi et quand
- ✅ Filtrer par utilisateur, type d'action, date

**Contrôleur** : `app/Http/Controllers/Dashboard/AuditLogController.php`
**Middleware** : `admin` (routes protégées)
**Permission Check** : `canAccessAuditLogs()`

### 5. **Configuration SSO (Single Sign-On)**
- ✅ Configurer l'authentification SSO
- ✅ Gérer les fournisseurs d'identité (Google, Microsoft, etc.)
- ✅ Activer/désactiver SSO

**Contrôleur** : `app/Http/Controllers/Dashboard/SSOController.php`
**Middleware** : `admin` (routes protégées)
**Permission Check** : `canConfigureSSO()`

### 6. **Statistiques Globales**
- ✅ Vue d'ensemble des événements
- ✅ Taux d'inscription global
- ✅ Revenus générés
- ✅ Utilisateurs actifs
- ✅ Performance par catégorie

**Contrôleur** : `app/Http/Controllers/Dashboard/StatisticsController.php`
**Middleware** : `dashboard` (partagé avec organisateurs)

### 7. **Envoi d'Emails**
- ✅ Envoyer des emails à tous les inscrits d'un événement
- ✅ Envoyer des communications aux organisateurs

**Contrôleur** : `app/Http/Controllers/Dashboard/EvenementController.php::sendEmail()`
**Permission Check** : `canSendEmails()`

---

## 👥 ORGANISATEUR - Droits et Accès

### 1. **Gestion de ses Événements**
- ✅ Créer ses propres événements (statut : "En attente" par défaut)
- ✅ Éditer ses propres événements
- ✅ Supprimer ses propres événements (avant validation admin)
- ❌ NE PEUT PAS voir les événements des autres organisateurs
- ❌ NE PEUT PAS changer le statut (sauf si promu admin)

### 2. **Gestion des Inscriptions**
- ✅ Voir la liste des inscrits à ses événements
- ✅ Exporter la liste des participants
- ✅ Envoyer des emails aux inscrits

**Permission Check** : `canManageInscriptions()`

### 3. **Statistiques de ses Événements**
- ✅ Voir les stats de ses propres événements (nombre d'inscrits, taux de remplissage)
- ❌ Ne voit pas les stats globales
- ❌ Ne voit pas les stats des autres organisateurs

**Permission Check** : `canAccessOwnEventStats()`

### 4. **Promotion Automatique**
- Si un Participant crée son premier événement → automatiquement promu Organisateur
- L'admin peut aussi le promouvoir directement

---

## 👨‍👩‍👧‍👦 PARTICIPANT - Droits et Accès

### 1. **Consultation des Événements**
- ✅ Voir la liste des événements publics
- ✅ Consulter les détails d'un événement
- ✅ Rechercher des événements (par catégorie, lieu, date)

### 2. **Inscription aux Événements**
- ✅ S'inscrire à un événement
- ✅ Annuler son inscription
- ✅ Télécharger son QR code d'accès
- ✅ Voir ses inscriptions actives

### 3. **Réseau des Participants**
- ✅ Voir les autres participants à ses événements
- ✅ Consulter leurs profils (nom, email)

### 4. **Profil Personnel**
- ✅ Éditer son profil
- ✅ Changer son mot de passe
- ✅ Supprimer son compte

---

## 🔒 Protections et Middlewares

### Enregistrement des Middlewares
**Fichier** : `bootstrap/app.php`

```php
$middleware->alias([
    'admin'      => \App\Http\Middleware\AdminMiddleware::class,
    'dashboard'  => \App\Http\Middleware\DashboardMiddleware::class,
]);
```

### Middleware `admin`
- **Fichier** : `app/Http/Middleware/AdminMiddleware.php`
- **Fonction** : Bloque l'accès sauf pour les administrateurs
- **Statut HTTP** : 403 Forbidden

### Middleware `dashboard`
- **Fichier** : `app/Http/Middleware/DashboardMiddleware.php`
- **Fonction** : Autorise Admin + Organisateur + Participants autorisés
- **Statut HTTP** : 403 Forbidden

---

## 📋 Table des Routes Protégées

| Route | Rôle Requis | Middleware | Action |
|-------|-------------|-----------|--------|
| `/dashboard/evenements` | Admin/Org | dashboard | Voir événements |
| `/dashboard/evenements/create` | Admin/Org | dashboard | Créer événement |
| `/dashboard/evenements/{id}/edit` | Admin/Org | dashboard | Éditer événement |
| `/dashboard/evenements/{id}/delete` | Admin/Org | dashboard | Supprimer événement |
| `/dashboard/evenements/{id}/confirm` | Admin | admin | Valider événement |
| `/dashboard/evenements/{id}/reject` | Admin | admin | Rejeter événement |
| `/dashboard/utilisateurs` | Admin | admin | Voir tous les utilisateurs |
| `/dashboard/utilisateurs/{id}/edit` | Admin | admin | Modifier un utilisateur |
| `/dashboard/utilisateurs/{id}/delete` | Admin | admin | Supprimer un utilisateur |
| `/dashboard/categories` | Admin | admin | Gérer catégories |
| `/dashboard/audit-logs` | Admin | admin | Voir logs d'audit |
| `/dashboard/sso` | Admin | admin | Configurer SSO |
| `/dashboard/statistics` | Admin/Org | dashboard | Voir statistiques |

---

## 🎯 Flux de Création d'Événement

### Cas 1 : Participant crée un événement
1. Participant remplit le formulaire
2. Événement créé avec statut "En attente"
3. Participant promu automatiquement à Organisateur
4. Admin doit valider l'événement
5. Une fois validé → Statut "Planifié"

### Cas 2 : Organisateur crée un événement
1. Organisateur remplit le formulaire
2. Événement créé avec statut "En attente"
3. Admin doit valider l'événement
4. Une fois validé → Statut "Planifié"

### Cas 3 : Admin crée un événement
1. Admin remplit le formulaire
2. Admin peut choisir l'organisateur
3. Événement créé avec le statut choisi (par défaut "Planifié")
4. Pas besoin de validation

---

## 🔐 Fonctions de Permission du Modèle Utilisateur

**Fichier** : `app/Models/Utilisateur.php`

```php
// Vérifications de rôle
$user->isAdmin()              // Est-ce un administrateur ?
$user->isOrganisateur()       // Est-ce un organisateur ?

// Permissions Admin
$user->canManageAllAccounts()      // Gérer tous les comptes
$user->canCreateAndDeleteEvents()  // Créer/supprimer tous les événements
$user->canAccessAuditLogs()        // Accéder aux logs d'audit
$user->canConfigureSSO()           // Configurer SSO
$user->canManageAllUserRoles()     // Gérer les rôles des utilisateurs

// Permissions Organisateur
$user->canCreateOwnEvents()        // Créer ses propres événements
$user->canManageInscriptions()     // Gérer ses inscriptions
$user->canSendEmails()             // Envoyer des emails
$user->canAccessOwnEventStats()    // Voir ses stats

// Accès général
$user->hasDashboardAccess()        // Peut accéder au dashboard ?
```

---

## 🚨 Considérations de Sécurité

1. **Admin par défaut** : Le premier utilisateur inscrit devient admin
2. **Mot de passe** : Hash bcrypt avec Laravel
3. **Authentification** : Middleware Laravel Auth
4. **CSRF** : Protection CSRF sur tous les formulaires
5. **Validation** : Validation stricte côté serveur
6. **Autorisation** : Check d'autorisation avant chaque action

---

## 📝 Notes d'Implémentation

- Les contrôles d'accès sont appliqués à deux niveaux :
  1. **Route level** : Middleware sur les routes
  2. **Controller level** : Checks dans les méthodes
- Les organisateurs ne voient que leurs propres événements
- Les admin voient tous les événements
- Les participants ne voient que les événements publics validés
