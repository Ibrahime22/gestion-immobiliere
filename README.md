# 🏢 Système de Gestion Immobilière

**Français** · [English](README.en.md)

Plateforme de gestion immobilière (propriétés, locataires, contrats, paiements) construite avec **trois technologies autour d'une même base MySQL** : un dashboard web **Laravel**, une API REST **Spring Boot** sécurisée par JWT et une application mobile **Flutter** capable de se connecter aux deux backends.

Projet de Licence 3 en génie informatique, Université Gamal Abdel Nasser de Conakry (cours Laravel / JEE / Spring Boot), réalisé par **Ibrahima Diallo**.

| Tableau de bord (Laravel) | Propriétés | Application Flutter |
|---|---|---|
| ![Tableau de bord](docs/captures/immobilier-dashboard.png) | ![Propriétés](docs/captures/immobilier-properties.png) | ![Flutter](docs/captures/immobilier-flutter.png) |

**Technologies** : Laravel 11 (PHP 8.3, Blade, Bootstrap, Sanctum, Chart.js) · Spring Boot 3.2 (Java 17, Spring Security, JWT, JPA/Hibernate) · Flutter 3.19 (Dart) · MySQL

Application complète de gestion immobilière comprenant trois modules :

1. **Dashboard central** — disponible en deux versions, **Laravel** et **Spring Boot**, pour la gestion des propriétés, locataires, contrats et paiements.
2. **API REST** (Spring Boot) — utilisée par l'application mobile.
3. **Application mobile** (Flutter) — CRUD complet sur les **propriétés** (table principale du système), connectée à l'API via des webservices REST.

---

## 📁 Structure du projet

```
immobilier/
├── laravel-dashboard/      → Dashboard web (Laravel + Blade + Bootstrap)
├── springboot-api/         → API REST (Spring Boot + Spring Security + JWT)
└── flutter-mobile/          → Application mobile (Flutter, CRUD propriétés)
```

Ouvrez le dossier `immobilier/` complet dans **Visual Studio Code** : les trois sous-dossiers
apparaîtront dans l'explorateur de fichiers, chacun pouvant être lancé indépendamment.

Extensions VS Code recommandées :
- **PHP Intelephense** + **Laravel Blade Formatter** (pour `laravel-dashboard`)
- **Extension Pack for Java** + **Spring Boot Extension Pack** (pour `springboot-api`)
- **Flutter** + **Dart** (pour `flutter-mobile`)

---

## 🗄️ Base de données partagée

Les deux dashboards (Laravel et Spring Boot) et l'API utilisent **la même base MySQL** : `immobilier_db`.

### Table principale : `properties`
C'est la table centrale du système — elle représente les biens immobiliers et est utilisée par
le CRUD Flutter.

Autres tables : `tenants` (locataires), `contracts` (contrats), `payments` (paiements), `users` (gestionnaires).

### Création de la base
```sql
CREATE DATABASE immobilier_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## 1️⃣ Dashboard Laravel

### Prérequis
- PHP >= 8.1, Composer, MySQL

### Installation
```bash
cd laravel-dashboard
composer install
cp .env.example .env
php artisan key:generate
```

Configurez `.env` avec vos identifiants MySQL (`DB_DATABASE=immobilier_db`), puis :

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

➡️ Dashboard accessible sur **http://localhost:8000**

### Connexion par défaut
- Email : `admin@immobilier.com`
- Mot de passe : `password`

### Fonctionnalités
- Tableau de bord avec statistiques (graphiques Chart.js)
- CRUD complet : Propriétés, Locataires, Contrats, Paiements
- Génération automatique des références (`REF-2026-0001`) et numéros de contrat
- Échéancier de paiement généré automatiquement à la création d'un contrat actif
- Filtres et recherche sur toutes les listes

---

## 2️⃣ API Spring Boot

### Prérequis
- Java 17, Maven, MySQL

### Installation
```bash
cd springboot-api
```

Le mot de passe MySQL et la clé JWT ne sont pas dans le dépôt : définissez-les avant de lancer l'API.

```bash
export DB_PASSWORD=votre_mot_de_passe_mysql
export JWT_SECRET=une_longue_cle_secrete_d_au_moins_32_caracteres
```

Le reste de la configuration est dans `src/main/resources/application.properties` (même base `immobilier_db`).

```bash
mvn clean install
mvn spring-boot:run
```

➡️ API accessible sur **http://localhost:8080/api/v1**

### Endpoints principaux

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| POST | `/api/v1/auth/login` | Connexion (retourne un JWT) |
| POST | `/api/v1/auth/register` | Inscription gestionnaire |
| GET | `/api/v1/auth/me` | Profil utilisateur connecté |
| GET | `/api/v1/properties` | Liste paginée + filtres (search, type, status, city) |
| GET | `/api/v1/properties/{id}` | Détail d'une propriété |
| POST | `/api/v1/properties` | Créer une propriété |
| PUT | `/api/v1/properties/{id}` | Modifier une propriété |
| DELETE | `/api/v1/properties/{id}` | Supprimer (soft delete) |
| GET | `/api/v1/properties/stats` | Statistiques (par statut, par type) |

Toutes les routes `/api/v1/properties/**` nécessitent l'en-tête :
```
Authorization: Bearer <token>
```

### Test rapide avec curl
```bash
# Connexion
curl -X POST http://localhost:8080/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@immobilier.com","password":"password"}'

# Liste des propriétés (remplacer TOKEN)
curl http://localhost:8080/api/v1/properties \
  -H "Authorization: Bearer TOKEN"
```

---

## 3️⃣ Application mobile Flutter

### Prérequis
- Flutter SDK >= 3.0

### Installation
```bash
cd flutter-mobile
flutter pub get
```

### Configuration de l'URL de l'API
Ouvrez `lib/services/api_service.dart` et adaptez `baseUrl` selon l environnement :

```dart
static const String baseUrl = 'http://10.0.2.2:8080/api/v1'; // Émulateur Android
// static const String baseUrl = 'http://localhost:8080/api/v1'; // Simulateur iOS
// static const String baseUrl = 'http://192.168.1.x:8080/api/v1'; // Appareil physique (IP locale)
```

### Lancement
```bash
flutter run
```

### Fonctionnalités (CRUD sur les propriétés)
- **Login** via JWT (token persisté avec `shared_preferences`)
- **Liste** des propriétés avec recherche, filtres (type/statut), pagination infinie
- **Création** d'une propriété (formulaire complet)
- **Détail** d'une propriété (caractéristiques, équipements, localisation)
- **Modification** d'une propriété
- **Suppression** avec confirmation

---

## 🔄 Architecture générale

```
┌─────────────────────┐         ┌──────────────────────┐
│  Dashboard Laravel   │ ──────▶ │                       │
│  (Web - Blade)       │         │     MySQL             │
└─────────────────────┘         │   immobilier_db       │
                                  │  (properties,         │
┌─────────────────────┐         │   tenants, contracts,  │
│  API Spring Boot     │ ──────▶ │   payments, users)     │
│  (REST + JWT)        │         │                       │
└─────────┬───────────┘         └──────────────────────┘
          │ webservices REST (JSON)
          ▼
┌─────────────────────┐
│  App Mobile Flutter  │
│  (CRUD propriétés)   │
└─────────────────────┘
```

---

## 🍎 Installation pas à pas sur macOS

Guide détaillé (MAMP, Java 17, Maven, Flutter, dépannage) : [docs/INSTALLATION-macOS.md](docs/INSTALLATION-macOS.md).

## Licence

[MIT](LICENSE)

## 👤 Auteur

**Ibrahima Diallo** · [GitHub](https://github.com/Ibrahime22) · [LinkedIn](https://www.linkedin.com/in/ibrahima-diallo-31b52b160) · [Portfolio](https://portfolio-ibrahima-diallo.vercel.app)

Projet de Licence 3 réalisé pour une évaluation.
