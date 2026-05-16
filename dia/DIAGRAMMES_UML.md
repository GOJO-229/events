@startuml
actor Organisateur
participant Assistant
participant Système
participant "Base de Données" as BD
participant Admin

Organisateur -> Assistant : Clique "Créer événement"
Assistant -> Organisateur : Question 1 : Titre ?
Organisateur -> Assistant : Répond "Conférence IA"
Assistant -> Organisateur : Question 2 : Date ?
Organisateur -> Assistant : Répond "2026-06-15"
Assistant -> Organisateur : Question 3 : Lieu ?
Organisateur -> Assistant : Répond "Paris"
Assistant -> Organisateur : Résumé et validation
Organisateur -> Assistant : Valide la création
Assistant -> Système : Envoie les données
Système -> Système : Valide les données

alt Validation OK
  Système -> BD : Crée événement
  BD --> Système : Événement créé
  Système -> Admin : Notifie validation
  Système --> Assistant : Succès
  Assistant --> Organisateur : Événement créé
else Erreur
  Système --> Assistant : Erreur de validation
  Assistant --> Organisateur : Corrigez les champs
end
@enduml# DIAGRAMMES UML - SYSTÈME DE GESTION ÉVÉNEMENTS ITELO

**Document:** Analyse Fonctionnelle du Projet Itelo  
**Date:** 12 Mai 2026  
**Version:** 2.0 (Simplifiée)  
**Auteur:** Système de Gestion d'Événements Itelo

---

## TABLE DES MATIÈRES

1. [Figure 1: Diagramme de cas d'utilisation - S'inscrire à un événement](#figure-1)
2. [Figure 2: Diagramme de séquence - Créer un compte](#figure-2)
3. [Figure 3: Diagramme de séquence - S'authentifier](#figure-3)
4. [Figure 4: Diagramme de séquence - Créer un événement](#figure-4)

---

## FIGURE 1: Diagramme de cas d'utilisation - S'inscrire à un événement {#figure-1}

### Description:
Le participant s'inscrit à un événement à travers le système.

### Acteurs:
- **Participant:** L'utilisateur qui s'inscrit

### Cas d'utilisation:
1. **S'inscrire à événement** (principal)
   - Consulter l'événement
   - Confirmer l'inscription
   - Générer code QR

### Flux:
```
Participant → S'inscrire à événement
              ├→ Consulter événement
              ├→ Confirmer inscription
              └→ Générer code QR
```

---

## FIGURE 2: Diagramme de séquence - Créer un compte {#figure-2}

### Description:
Processus simple de création de compte utilisateur.

### Étapes:

```
┌─────────────┬──────────────┬─────────────────┐
│ Utilisateur │   Système    │ Base de Données │
└─────────────┴──────────────┴─────────────────┘
      │              │              │
      │─ 1. Clique "S'inscrire" →|              │
      │              │              │
      │─ 2. Envoie formulaire ────→|              │
      │              │              │
      │         3. Valide données   │
      │              │              │
      │ ← 4. Crée compte ──────────→│
      │              │              │
      │              │← 5. Compte créé
      │              │              │
      │ ← 6. Confirmation ─────────|
      │              │              │
```

### Points clés:
- ✓ Validation des données
- ✓ Création en base de données
- ✓ Confirmation à l'utilisateur

---

## FIGURE 3: Diagramme de séquence - S'authentifier {#figure-3}

### Description:
Processus d'authentification et création de session.

### Étapes:

```
┌─────────────┬──────────────┬─────────────────┬─────────┐
│ Utilisateur │   Système    │ Base de Données │ Session │
└─────────────┴──────────────┴─────────────────┴─────────┘
      │              │              │              │
      │─ 1. Clique "Connexion" →|              │              │
      │              │              │              │
      │─ 2. Envoie email/mdp ──→|              │              │
      │              │              │              │
      │         3. Vérifie identifiants           │              │
      │              │              │              │
      │ ← 4. Utilisateur trouvé ─|              │
      │              │              │              │
      │         5. Crée session ──────────────────→|
      │              │              │              │
      │              │              │← 6. Token créé
      │              │              │              │
      │ ← 7. Connexion OK ────────|              │
      │              │              │              │
```

### Points clés:
- ✓ Vérification des identifiants
- ✓ Création de session sécurisée
- ✓ Token de session

---

## FIGURE 4: Diagramme de séquence - Créer un événement {#figure-4}

### Description:
Création d'un événement via l'assistant chatbot avec validation admin.

### Étapes:

```
┌──────────────┬──────────────┬──────────────┬─────────────────┬───────┐
│ Organisateur │  Assistant   │   Système    │ Base de Données │ Admin │
└──────────────┴──────────────┴──────────────┴─────────────────┴───────┘
      │              │              │              │              │
      │─ 1. Clique "Créer événement" →|              │              │
      │              │              │              │              │
      │ ← 2. Question 1: Titre ? ──|              │              │
      │              │              │              │              │
      │─ 3. Répond: "Conférence IA" →|              │              │
      │              │              │              │              │
      │ ← 4. Question 2: Date ? ──|              │              │
      │              │              │              │              │
      │─ 5. Répond: "2026-06-15" ──→|              │              │
      │              │              │              │              │
      │ ← 6. Question 3: Lieu ? ──|              │              │
      │              │              │              │              │
      │─ 7. Répond: "Paris" ──────→|              │              │
      │              │              │              │              │
      │ ← 8. Résumé et valide ────|              │              │
      │              │              │              │              │
      │─ 9. Crée événement ──────→|              │              │
      │              │              │              │              │
      │         10. Envoie données ──→|              │              │
      │              │              │              │              │
      │         11. Valide données    │              │              │
      │              │              │              │              │
      ├─ CAS 1: SUCCÈS ────────────────────────────┐              │
      │              │              │              │              │
      │         12. Crée événement ──────────────→|              │
      │              │              │              │              │
      │              │              │← 13. Créé   │              │
      │              │              │              │              │
      │         14. Notifie admin ──────────────────────────────→|
      │              │              │              │              │
      │ ← 15. Succès ────────|              │              │
      │              │              │              │              │
      │ ← 16. Événement créé ✓ ──|              │              │
      │              │              │              │              │
      │
      ├─ CAS 2: ERREUR ────────────────────────────┐              │
      │              │              │              │              │
      │ ← Erreur de validation ──|              │              │
      │              │              │              │              │
      │ ← Corrigez ces champs ────|              │              │
      │              │              │              │              │
```

### Cas de succès:
1. Organisateur pose 3 questions via chatbot
2. Récapitulatif affiché
3. Événement créé en base de données
4. Administrateur notifié pour validation
5. Événement prêt pour approbation

### Cas d'erreur:
1. Validation échoue
2. Système retourne les erreurs
3. Organisateur corrige et réessaye

---

## RÉSUMÉ SIMPLE

| Cas d'utilisation | Acteur | Étapes | Résultat |
|------------------|--------|--------|----------|
| **S'inscrire** | Participant | 3 | Code QR généré |
| **Créer compte** | Utilisateur | 6 | Compte créé |
| **S'authentifier** | Utilisateur | 7 | Session créée |
| **Créer événement** | Organisateur | 16 | En attente de validation |

---

**Fin du document**
