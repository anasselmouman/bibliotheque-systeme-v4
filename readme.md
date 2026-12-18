<p align="center">
  <img src="public/images/logo.png" alt="Logo Bibliothèque ENS" width="140">
</p>

<h1 align="center">📚 Bibliothèque ENS — Système de Gestion de Bibliothèque (V.4)</h1>

<p align="center">
  Application web de gestion du fonds documentaire, des usagers et des réservations / emprunts de la bibliothèque de l'École Normale Supérieure.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-6.x-FF2D20?logo=laravel&logoColor=white" alt="Laravel 6">
  <img src="https://img.shields.io/badge/PHP-%E2%89%A5%207.2-777BB4?logo=php&logoColor=white" alt="PHP 7.2+">
  <img src="https://img.shields.io/badge/MySQL-Triggers%20%26%20Events-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Blade-Templates-F05340" alt="Blade">
  <img src="https://img.shields.io/badge/Licence-MIT-green" alt="MIT">
</p>

---

## 📑 Table des matières

1. [Présentation du projet](#-présentation-du-projet)
2. [Objectifs](#-objectifs)
3. [Acteurs et rôles](#-acteurs-et-rôles)
4. [Fonctionnalités](#-fonctionnalités)
   - [Espace administrateur](#️-espace-administrateur)
   - [Espace usager (étudiant / employé)](#-espace-usager-étudiant--employé)
5. [Cycle de vie d'une réservation](#-cycle-de-vie-dune-réservation)
6. [Modèle de données](#️-modèle-de-données)
7. [Automatisations côté base de données](#️-automatisations-côté-base-de-données)
8. [Architecture technique](#️-architecture-technique)
9. [Structure du projet](#-structure-du-projet)
10. [Installation et configuration](#-installation-et-configuration)
11. [Comptes de démonstration](#-comptes-de-démonstration)
12. [Liste des routes](#️-liste-des-routes)
13. [Sécurité](#-sécurité)
14. [Pistes d'amélioration](#-pistes-damélioration)
15. [Licence](#-licence)

---

## 🎯 Présentation du projet

**Bibliothèque ENS** est une application web développée avec le framework **Laravel 6** qui permet de **numériser et centraliser la gestion d'une bibliothèque universitaire**.

Elle remplace la gestion manuelle (registres papier, fiches d'emprunt) par une plateforme unique où :

- les **bibliothécaires (administrateurs)** gèrent le catalogue des documents, leurs exemplaires physiques, les comptes des usagers et le traitement des demandes de réservation ;
- les **étudiants** et les **employés** consultent le catalogue en ligne, vérifient la disponibilité des documents, les réservent à distance et suivent l'historique de leurs emprunts.

L'application est entièrement en **français** et s'appuie sur une base de données **MySQL** enrichie de **triggers** et d'un **événement planifié** qui garantissent automatiquement la cohérence des stocks et des réservations.

---

## 🧭 Objectifs

| Objectif | Comment l'application y répond |
|---|---|
| Centraliser le catalogue | Gestion des documents classés par **domaines** et **thèmes**, avec type (livre, rapport, fascicule…) |
| Suivre chaque exemplaire physique | Chaque exemplaire possède un **numéro d'inventaire** unique et un statut de disponibilité |
| Simplifier la réservation | Les usagers réservent en un clic depuis leur espace |
| Contrôler les emprunts | L'administrateur confirme, rejette ou enregistre le retour de chaque emprunt |
| Éviter les réservations « fantômes » | Les réservations non traitées sont **rejetées automatiquement après 24 h** |
| Garantir la cohérence des données | Des **triggers MySQL** mettent à jour la disponibilité des exemplaires automatiquement |

---

## 👥 Acteurs et rôles

L'application distingue trois types d'utilisateurs (champ `type` de la table `utilisateurs`) :

| Rôle | Description | Accès |
|---|---|---|
| 🛡️ **Administrateur** (`admin`) | Bibliothécaire / gestionnaire | Tableau de bord, gestion des utilisateurs, documents, exemplaires et réservations (`/admin/...`) |
| 🎓 **Étudiant** (`etudiant`) | Rattaché à une **filière** ; compte activable/désactivable | Catalogue, réservations personnelles (`/user/...`) |
| 💼 **Employé** (`employe`) | Rattaché à un **département**, identifié par son numéro **DOTI** | Catalogue, réservations personnelles (`/user/...`) |

La connexion se fait avec le **code utilisateur** (code MASAR ou CIN) et un **mot de passe**. Après authentification, l'utilisateur est redirigé automatiquement :

- vers `/admin/dashboard` s'il est administrateur ;
- vers `/user/books` s'il est étudiant ou employé.

---

## ✨ Fonctionnalités

### 🛡️ Espace administrateur

#### 📊 Tableau de bord
- Statistiques en temps réel sous forme de cartes cliquables :
  - nombre de **réservations actives** (en attente) ;
  - nombre de **documents** du catalogue ;
  - nombre d'**étudiants inscrits** ;
  - nombre d'**employés**.
- Chaque carte redirige vers la page de gestion correspondante (avec filtre pré-appliqué).

#### 👤 Gestion des utilisateurs
- **Liste paginée** de tous les utilisateurs.
- **Recherche multicritère** : par CIN, code utilisateur ou nom complet (« nom prénom » ou « prénom nom »).
- **Filtrage par type** : administrateur, étudiant, employé.
- **Création en deux étapes** :
  1. saisie des informations communes (code, CIN, nom, prénom, téléphone, type, mot de passe) ;
  2. complément spécifique selon le type :
     - **Étudiant** → choix de la filière et statut actif/inactif ;
     - **Employé** → numéro DOTI et département.
- **Validation des données** : CIN au format marocain (2 lettres majuscules + au moins 6 chiffres, ex. `AB123456`), code unique, mot de passe d'au moins 4 caractères.
- **Consultation** de la fiche détaillée, **modification** et **suppression** (suppression en cascade des données liées).

#### 📖 Gestion des documents
- **Catalogue paginé** avec recherche par titre, code ou auteur.
- **Navigation par domaine** avec filtres par **thème** et par **type** de document.
- **Ajout d'un document** : choix préalable du domaine, puis saisie du code, titre, auteur, type (`livre`, `rapport`, `fascicule`, `autre`), éditeur, collection et thème.
- **Modification** et **suppression** de documents.
- **Téléversement d'une image de couverture** (JPEG/PNG, 2 Mo max.), stockée dans `public/images/books/{codeDoc}.jpg`. Une image par défaut est affichée en l'absence de couverture.

#### 🏷️ Gestion des exemplaires
- Depuis la fiche d'un document, ajout d'exemplaires physiques identifiés par un **numéro d'inventaire unique**.
- Visualisation de la disponibilité de chaque exemplaire.
- Suppression d'un exemplaire.

#### 🔄 Gestion des réservations et emprunts
Interface organisée en **trois onglets** :

| Onglet | Contenu | Actions possibles |
|---|---|---|
| ⏳ **En attente** | Réservations à l'état `reserve` | Confirmer (en attribuant un exemplaire disponible) ou rejeter |
| 📕 **Empruntés** | Documents actuellement prêtés (`emprunte`) | Enregistrer le retour |
| 🗂️ **Historique** | Réservations `retourne` ou `rejete` | Consultation |

- **Filtres** : par code utilisateur, code document, numéro d'inventaire et **intervalle de dates**.
- **Page de détail** d'une réservation affichant l'usager, le document et la liste des exemplaires disponibles à attribuer.

---

### 🎓 Espace usager (étudiant / employé)

#### 🔎 Catalogue des documents
- Affichage des documents sous forme de **cartes** (couverture, titre, auteur, nombre d'exemplaires disponibles).
- **Défilement infini / « Charger plus »** en AJAX, sans rechargement de page.
- **Recherche** par titre, auteur ou code du document.
- **Exploration par domaine** avec filtres dynamiques par **thème** et par **type**.
- Indication visuelle des documents déjà réservés ou empruntés par l'usager.

#### 📌 Réservation
- Réservation **en un clic** d'un document, uniquement s'il reste **au moins un exemplaire disponible**.
- Opération exécutée dans une **transaction** pour garantir la cohérence.
- Messages de confirmation ou d'erreur clairs.

#### 📋 Mes réservations
Suivi personnel organisé en trois onglets :
- **En attente** — avec possibilité d'**annuler** la réservation ;
- **Empruntés** — documents actuellement en possession de l'usager ;
- **Historique** — documents retournés ou réservations rejetées.

---

## 🔁 Cycle de vie d'une réservation

```
                 ┌──────────────────────────┐
  Usager ──────▶ │   reserve (en attente)   │ ───── annulation par l'usager ──▶ (supprimée)
                 └────────────┬─────────────┘
                              │
          ┌───────────────────┼─────────────────────────────┐
          │ Admin confirme    │ Admin rejette               │ Aucune action pendant 24 h
          │ + attribue un     │                             │ (événement MySQL automatique)
          │ exemplaire        ▼                             ▼
          │           ┌──────────────┐              ┌──────────────┐
          ▼           │    rejete    │              │    rejete    │
 ┌──────────────────┐ └──────────────┘              └──────────────┘
 │ emprunte         │
 │ exemplaire → 🔴  │   (trigger : disponible = 0)
 └────────┬─────────┘
          │ Admin enregistre le retour
          ▼
 ┌──────────────────┐
 │ retourne         │   (trigger : disponible = 1, dateRetour = aujourd'hui)
 │ exemplaire → 🟢  │
 └──────────────────┘
```

---

## 🗄️ Modèle de données

### Tables principales

| Table | Clé primaire | Rôle |
|---|---|---|
| `utilisateurs` | `codeUtil` | Tous les comptes : CIN, nom, prénom, téléphone, type, mot de passe haché |
| `admins` | — (`codeUtil` FK) | Spécialisation administrateur |
| `etudiants` | — (`codeUtil` FK) | Spécialisation étudiant : `active`, `id_filier` |
| `employes` | — (`codeUtil` FK) | Spécialisation employé : `doti`, `id_departement` |
| `filiers` | `id` | Filières d'étude (Informatique, Physique-Chimie…) |
| `departements` | `id` | Départements (Informatique, Sciences Physiques…) |
| `domaines` | `id` | Grands domaines du savoir |
| `themes` | `id` | Thèmes rattachés à un domaine |
| `documents` | `codeDoc` | Notices bibliographiques : titre, auteur, type, éditeur, collection, domaine, thème |
| `exemplaires` | `inv` | Exemplaires physiques d'un document + disponibilité |
| `reserves` | (`codeUtil`, `codeDoc`, `dateEmp`) | Réservations et emprunts : état, exemplaire attribué, date de retour |

### Relations

```
                      ┌── admins
utilisateurs ── 1:1 ──┼── etudiants ── N:1 ── filiers
     │                └── employes  ── N:1 ── departements
     │
    1:N
     │
  reserves ── N:1 ── documents ── 1:N ── exemplaires
     │                  │   │                 │
     │                  │   └── N:1 ── themes ── N:1 ── domaines
     │                  └────── N:1 ─────────────────── domaines
     │                                        │
     └──────────── inv (exemplaire attribué) ─┘
```

- Un **utilisateur** est spécialisé en admin, étudiant ou employé (héritage par tables).
- Un **document** appartient à un **domaine** et, optionnellement, à un **thème**.
- Un **document** possède plusieurs **exemplaires**.
- Une **réservation** lie un utilisateur à un document ; lors de la confirmation, un **exemplaire** précis lui est attribué.
- Les suppressions sont propagées **en cascade** (ex. supprimer un document supprime ses exemplaires et réservations).

---

## ⚙️ Automatisations côté base de données

Une partie de la logique métier est déportée dans MySQL pour garantir l'intégrité des données, quelle que soit la source de la modification.

### Triggers (migration `2025_04_08_082941_triggers_bibliotheque.php`)

| Trigger | Déclencheur | Effet |
|---|---|---|
| `insert_based_on_type` | `AFTER INSERT` sur `utilisateurs` | Crée automatiquement la ligne correspondante dans `admins`, `etudiants` ou `employes` selon le type |
| `set_exemplaire_unavailable_on_emprunt` | `AFTER UPDATE` sur `reserves` | Passe l'exemplaire à **indisponible** lorsque la réservation devient `emprunte` |
| `set_exemplaire_available_on_retour_or_rejete` | `AFTER UPDATE` sur `reserves` | Rend l'exemplaire **disponible** lorsque le document est `retourne` |

### Événement planifié (migration `2025_04_08_120801_create_reject_event.php`)

| Événement | Fréquence | Effet |
|---|---|---|
| `reject_event` | Toutes les heures | Passe à `rejete` toute réservation restée `reserve` depuis plus de **24 heures** |

> ⚠️ **Important :** l'événement ne s'exécute que si le planificateur d'événements MySQL est activé :
> ```sql
> SET GLOBAL event_scheduler = ON;
> ```

> ℹ️ Le fichier `database_codes.text` à la racine contient d'anciennes versions de triggers (basées sur un champ `nbDisponible`) conservées à titre de référence ; ce sont les migrations qui font foi.

---

## 🏗️ Architecture technique

| Couche | Technologie |
|---|---|
| Framework back-end | **Laravel 6** (architecture MVC) |
| Langage | **PHP ≥ 7.2** |
| Base de données | **MySQL / MariaDB** (triggers + events) |
| ORM | **Eloquent** + Query Builder |
| Vues | **Blade** (deux layouts : `layouts.main` et `layouts.modern`) |
| Style | CSS personnalisé, **Bootstrap Icons**, Google Fonts |
| Interactions dynamiques | JavaScript natif (`fetch`/AJAX) pour le chargement progressif et les filtres |
| Assets | Laravel Mix (webpack), Sass |
| Authentification | Guard `session` Laravel avec le modèle personnalisé `App\Utilisateur` (mot de passe haché avec `bcrypt`) |
| Autorisation | Middleware personnalisé `AdminMiddleware` (alias `admin`) |

### Principaux composants

- **Contrôleurs Admin** (`app/Http/Controllers/Admin/`) : `AdminController`, `UtilisateurController`, `EtudiantController`, `EmployeController`, `DocumentController`, `DomaineController`, `ExemplaireController`, `ReserveController`.
- **Contrôleur Usager** (`app/Http/Controllers/User/BookController.php`) : catalogue, recherche, chargement progressif, réservation, annulation, suivi.
- **Authentification** (`app/Http/Controllers/Auth/LoginController.php`) : connexion par `codeUtil` + mot de passe, option « se souvenir de moi », redirection selon le rôle, déconnexion.
- **Modèles Eloquent** (`app/`) : `Utilisateur`, `Admin`, `Etudiant`, `Employe`, `Filier`, `Departement`, `Domaine`, `Theme`, `Document`, `Exemplaire`, `Reserve`.
- **Pages d'erreur personnalisées** : `404` (route de repli) et `500`.

---

## 📂 Structure du projet

```
bibliotheque-systeme V.4/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Contrôleurs de l'espace administrateur
│   │   │   ├── Auth/           # Connexion / déconnexion
│   │   │   └── User/           # Contrôleur de l'espace usager
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Utilisateur.php, Document.php, Exemplaire.php, Reserve.php, ...  # Modèles
│   └── Providers/
├── config/auth.php             # Provider d'authentification → App\Utilisateur
├── database/
│   ├── migrations/             # Schéma, triggers et événement planifié
│   ├── seeds/                  # Données de référence et comptes de démonstration
│   └── factories/              # Génération de documents/exemplaires fictifs
├── public/
│   ├── css/, js/
│   └── images/                 # Logo, fond, image par défaut, couvertures (books/)
├── resources/views/
│   ├── admin/                  # dashboard, documents, utilisateurs, reservations
│   ├── users/                  # books, reservations, sélection des domaines
│   ├── auth/login.blade.php
│   ├── layouts/                # main.blade.php, modern.blade.php
│   └── errors/                 # 404, 500
├── routes/web.php              # Toutes les routes de l'application
└── database_codes.text         # Anciennes versions SQL des triggers (référence)
```

---

## 🚀 Installation et configuration

### Prérequis

- PHP **≥ 7.2** (extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer**
- **MySQL 5.7+** ou **MariaDB** (avec droits de création de triggers et d'événements)
- *(Optionnel)* Node.js et npm pour recompiler les assets

### Étapes

1. **Cloner le projet**
   ```bash
   git clone <url-du-depot> bibliotheque-systeme
   cd bibliotheque-systeme
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Configurer l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Puis renseigner la base de données dans `.env` :
   ```env
   APP_NAME="Bibliothèque ENS"
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bibliotheque
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Créer la base de données**
   ```sql
   CREATE DATABASE bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Exécuter les migrations** (tables, triggers et événement)
   ```bash
   php artisan migrate
   ```

6. **Activer le planificateur d'événements MySQL**
   ```sql
   SET GLOBAL event_scheduler = ON;
   ```

7. **Insérer les données de référence et les comptes de démonstration**
   ```bash
   php artisan db:seed --class=TablesStatiquesSeeder
   php artisan db:seed --class=UtilisateursTableSeeder
   php artisan db:seed            # génère 20 documents fictifs
   ```

8. *(Optionnel)* **Compiler les assets front-end**
   ```bash
   npm install
   npm run dev
   ```

9. **Lancer le serveur de développement**
   ```bash
   php artisan serve
   ```
   L'application est accessible sur **http://localhost:8000/login**.

---

## 🔑 Comptes de démonstration

Créés par `UtilisateursTableSeeder` (à utiliser **uniquement en environnement de développement**) :

| Code utilisateur | Mot de passe | Type |
|---|---|---|
| `admin1` | `admin` | Administrateur |
| `admin2` | `admin` | Administrateur |
| `employe` | `employe` | Employé |
| `util` | `util` | Employé |
| `etudiant` | `etudiant` | Étudiant |

> 🔒 Pensez à supprimer ces comptes ou à changer leurs mots de passe avant toute mise en production.

### Données de référence (`TablesStatiquesSeeder`)

- **Filières** : Informatique, Physique-Chimie, Sciences, Langue Française, Langue Arabe.
- **Départements** : Informatique, Sciences Physiques, Biologie & Géologie, Langues et Communication, Didactique Générale.
- **Domaines** : Sciences de l'éducation, Biologie | Géologie, Langues et communication, Physiques | Chimique, Mathématique | Informatique.
- **Thèmes** : Pédagogie, Psychologie de l'éducation, Programmation Web, Méthodologie de recherche, Didactique disciplinaire.

---

## 🛣️ Liste des routes

### Authentification

| Méthode | URI | Description |
|---|---|---|
| GET | `/login` | Formulaire de connexion |
| POST | `/login` | Traitement de la connexion |
| DELETE | `/logout` | Déconnexion |

### Administration (`auth` + `admin`)

| Méthode | URI | Description |
|---|---|---|
| GET | `/admin/dashboard` | Tableau de bord |
| GET | `/admin/utilisateurs` | Liste / recherche des utilisateurs |
| GET / POST | `/admin/utilisateurs/create`, `/admin/utilisateurs` | Création d'un utilisateur |
| GET | `/admin/utilisateurs/{codeUtil}` | Fiche utilisateur |
| GET / PUT | `/admin/utilisateurs/{codeUtil}/edit`, `/admin/utilisateurs/{codeUtil}` | Modification |
| DELETE | `/admin/utilisateurs/{codeUtil}` | Suppression |
| GET / PUT | `/admin/etudiants/create`, `/admin/etudiants/{codeUtil}` | Complément étudiant |
| GET / PUT | `/admin/employes/create`, `/admin/employes/{codeUtil}` | Complément employé |
| GET | `/admin/documents` | Catalogue administrateur |
| GET | `/admin/documents/select` | Choix du domaine avant ajout |
| GET | `/admin/documents/{id}/create` | Formulaire d'ajout (domaine `id`) |
| POST | `/admin/documents` | Enregistrement d'un document |
| GET | `/admin/documents/{codeDoc}` | Fiche document + exemplaires |
| GET | `/admin/documents/edit/{codeDoc}/{domaine}` | Formulaire de modification |
| PUT / DELETE | `/admin/documents/{codeDoc}` | Modification / suppression |
| PUT | `/documents/{codeDoc}/image` | Mise à jour de la couverture |
| GET | `/admin/domaines/{id}` | Documents d'un domaine (filtres thème/type) |
| POST | `/admin/documents/{codeDoc}/exemplaires` | Ajout d'un exemplaire |
| DELETE | `/admin/exemplaires/{inv}` | Suppression d'un exemplaire |
| GET | `/admin/reservations?tab=attente\|empruntes\|historique` | Gestion des réservations |
| GET | `/admin/reservations/{codeDoc}/{codeUtil}/{dateEmp}` | Détail d'une réservation |
| POST | `/admin/reservations/confirmer` | Confirmer (emprunt) |
| POST | `/admin/reservations/rejeter` | Rejeter |
| POST | `/admin/reservations/retourner` | Enregistrer le retour |

### Espace usager (`auth`, préfixe `/user`)

| Méthode | URI | Description |
|---|---|---|
| GET | `/user/books` | Catalogue |
| GET | `/user/books/search?query=...` | Recherche |
| GET | `/user/books/load-more` | Chargement AJAX du catalogue |
| GET | `/user/books/search/load-more` | Chargement AJAX des résultats de recherche |
| GET | `/user/domaines` | Liste des domaines |
| GET | `/user/domaines/{id}/books` | Documents d'un domaine (filtres) |
| GET | `/user/domaines/{id}/load-more` | Chargement AJAX par domaine |
| POST | `/user/books/{codeDoc}/reserve` | Réserver un document |
| GET | `/user/reservations?tab=...` | Mes réservations |
| DELETE | `/user/reservations/{codeDoc}/cancel` | Annuler une réservation en attente |

Toute autre URL renvoie la **page 404 personnalisée**.

---

## 🔐 Sécurité

- **Mots de passe hachés** avec `bcrypt` (`Hash::make` / `Hash::check`).
- **Protection CSRF** sur tous les formulaires (middleware `VerifyCsrfToken`).
- **Contrôle d'accès** : middleware `auth` pour tout espace connecté, et `AdminMiddleware` qui renvoie une erreur **403** à tout non-administrateur tentant d'accéder à `/admin/*`.
- **Validation côté serveur** de toutes les saisies (formats, unicité, existence des clés étrangères, type et taille des images).
- **Transactions** lors de la réservation pour éviter les incohérences.
- **Intégrité référentielle** assurée par les clés étrangères et les suppressions en cascade.

---

## 🧩 Pistes d'amélioration

- Limiter le nombre de réservations / emprunts simultanés par usager.
- Bloquer la réservation pour les étudiants dont le compte est **inactif** (le champ `active` existe déjà).
- Ajouter une **date de retour prévue** et la gestion des **retards** (notifications, pénalités).
- Notifications par e-mail lors de la confirmation ou du rejet d'une réservation.
- Exports (PDF / Excel) des statistiques et de l'historique des emprunts.
- Unifier le chemin de stockage des couvertures (`images/` vs `images/books/`) dans tous les écrans usager.
- Supprimer les modèles hérités non utilisés (`app/Models/Book.php`, `app/Models/Borrowing.php`).
- Ajouter des tests automatisés (PHPUnit) sur le cycle de réservation.

---

## 📄 Licence

Ce projet est basé sur le framework Laravel, distribué sous licence [MIT](https://opensource.org/licenses/MIT).
