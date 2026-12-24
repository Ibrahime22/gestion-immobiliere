# 🏢 Système de Gestion Immobilière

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

## 👤 Auteur : 
Ibrahima Diallo

Projet réalisé dans le cadre d'un travail sur la gestion immobilière pour une évaluation.



# Guide d'installation — Projet Gestion Immobilière

Ce projet contient 3 applications qui partagent la même base de données MySQL :

- **laravel-dashboard/** — Dashboard web (Laravel 11 + PHP 8.3)
- **springboot-api/** — API REST sécurisée par JWT (Spring Boot 3.2 + Java 17)
- **flutter-mobile/** — Application mobile/web (Flutter 3.19)

> **Important** : les dossiers `vendor/`, `node_modules/`, `target/`, `build/`, `.dart_tool/` et `.env` ont été supprimés avant l'envoi pour réduire la taille du zip. Il faut les régénérer en suivant ce guide.

---

## Prérequis (macOS)

Le projet a été développé et testé sur **macOS 13 Ventura (Intel)**. Si vous êtes sur macOS 14+ ou Apple Silicon, certaines étapes (notamment Flutter et Homebrew) peuvent être plus simples — utilisez les versions standards recommandées par chaque outil dans ce cas.

Vous aurez besoin de :

1. **MAMP** (PHP + MySQL) — https://www.mamp.info/
2. **Composer** (gestionnaire de paquets PHP)
3. **Java 17** (JDK)
4. **Maven**
5. **Flutter SDK**
6. **VS Code** (ou un autre éditeur)

---

## 1. Installer MAMP (PHP + MySQL)

Téléchargez et installez MAMP depuis https://www.mamp.info/. Une fois installé :

- PHP se trouve dans `/Applications/MAMP/bin/php/php8.3.30/bin/`
- MySQL tourne par défaut sur le **port 8889**
- Identifiants MySQL par défaut : utilisateur `root`, mot de passe `root`

Ajoutez PHP au PATH. Ouvrez `~/.zprofile` (ou `~/.bash_profile`) et ajoutez :

```bash
export PATH="/Applications/MAMP/bin/php/php8.3.30/bin:$PATH"
```

Puis rechargez :

```bash
source ~/.zprofile
```

Démarrez MAMP (cliquez sur "Start Servers" dans l'application MAMP) — MySQL doit tourner sur le port 8889.

---

## 2. Installer Composer

```bash
brew install composer
```

(Si Homebrew n'est pas installé, suivez https://brew.sh/)

---

## 3. Installer Java 17 et Maven

### Java 17

Téléchargez Temurin 17 directement (plus simple que brew sur certains systèmes) :

```bash
cd ~/Downloads
curl -L -o temurin17.tar.gz "https://github.com/adoptium/temurin17-binaries/releases/download/jdk-17.0.13%2B11/OpenJDK17U-jdk_x64_mac_hotspot_17.0.13_11.tar.gz"
mkdir -p ~/java17
tar -xzf temurin17.tar.gz -C ~/java17 --strip-components=1
~/java17/Contents/Home/bin/java -version
```

> Sur Apple Silicon, remplacez `x64` par `aarch64` dans l'URL, ou utilisez `brew install openjdk@17`.

### Maven

```bash
cd ~/Downloads
curl -L -O https://archive.apache.org/dist/maven/maven-3/3.9.9/binaries/apache-maven-3.9.9-bin.tar.gz
tar -xzf apache-maven-3.9.9-bin.tar.gz
echo 'export PATH="$HOME/Downloads/apache-maven-3.9.9/bin:$PATH"' >> ~/.zprofile
source ~/.zprofile
mvn -v
```

> **Note** : si `brew install maven` ou `brew install openjdk@17` fonctionne directement sur votre système, c'est plus simple — utilisez cette méthode manuelle uniquement en cas de problème (macOS 13 n'est plus officiellement supporté par Homebrew).

---

## 4. Installer Flutter

```bash
cd ~/Downloads
curl -O https://storage.googleapis.com/flutter_infra_release/releases/stable/macos/flutter_macos_3.19.6-stable.zip
unzip flutter_macos_3.19.6-stable.zip
echo 'export PATH="$HOME/Downloads/flutter/bin:$PATH"' >> ~/.zprofile
source ~/.zprofile
flutter --version
```

> Sur macOS 14+ ou Apple Silicon, vous pouvez utiliser directement `brew install --cask flutter` ou la dernière version stable de https://docs.flutter.dev/get-started/install.

---

## 5. Configurer et lancer Laravel

```bash
cd laravel-dashboard
composer install --no-blocking
```

Créez le fichier `.env` :

```bash
cp .env.example .env
php artisan key:generate
```

Éditez `.env` et configurez la base de données :


> ⚠️ **Important** : `APP_URL` doit être `http://localhost:8000` (pas `127.0.0.1:8000`), sinon vous aurez des erreurs "419 Page Expirée" lors de la connexion.

Créez la base de données dans phpMyAdmin (via MAMP, http://localhost:8888/phpMyAdmin) :

```sql
CREATE DATABASE immobilier_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Préparez les dossiers de stockage (peuvent manquer après le zip) :

```bash
mkdir -p bootstrap/cache
mkdir -p storage/framework/{cache,sessions,views,testing}
mkdir -p storage/logs
mkdir -p public/storage
mkdir -p storage/app/public
php artisan storage:link
```

Lancez les migrations et le seed :

```bash
php artisan migrate --seed
```

Cela crée un compte admin :
- **Email** : `admin@immobilier.com`
- **Mot de passe** : `password`

Lancez le serveur :

```bash
php artisan serve
```

Accédez à **http://localhost:8000** et connectez-vous avec les identifiants ci-dessus.

---

## 6. Configurer et lancer Spring Boot

Vérifiez/ajustez `springboot-api/src/main/resources/application.properties` :

```properties
spring.datasource.url=jdbc:mysql://localhost:8889/immobilier_db?useSSL=false&allowPublicKeyRetrieval=true&serverTimezone=America/Toronto
spring.datasource.username=root
spring.datasource.password=root
```

> Le port `8889` correspond à MySQL via MAMP. Si vous utilisez une autre installation MySQL (port 3306 standard), adaptez en conséquence.

Lancez l'API avec Java 17 explicitement (important si vous avez plusieurs versions de Java installées) :

```bash
cd springboot-api
JAVA_HOME=$HOME/java17/Contents/Home mvn spring-boot:run
```

L'API démarre sur **http://localhost:8080/api/v1**.

Testez le login :

```bash
curl -X POST http://localhost:8080/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@immobilier.com","password":"password"}'
```

Vous devez recevoir un token JWT en réponse.

---

## 7. Configurer et lancer Flutter

```bash
cd flutter-mobile
flutter pub get
```

Si le support web n'est pas configuré (erreur "not configured to build on the web") :

```bash
flutter create . --platforms=web --project-name immobilier_mobile
```

Vérifiez l'URL de l'API dans `lib/services/api_service.dart` :

```dart
static const String baseUrl = 'http://localhost:8080/api/v1'; // Web/Chrome
```

> Pour un émulateur Android, utilisez `http://10.0.2.2:8080/api/v1`. Pour un appareil physique, utilisez l'adresse IP locale de votre Mac (`http://192.168.x.x:8080/api/v1`).

Lancez l'app dans Chrome :

```bash
flutter run -d chrome
```

---

## Résumé : lancer le projet au quotidien

Une fois tout installé, pour relancer le projet, ouvrez **3 terminaux** :

**Terminal 1 — Laravel**
```bash
cd laravel-dashboard && php artisan serve
```
→ http://localhost:8000 (admin@immobilier.com / password)

**Terminal 2 — Spring Boot**
```bash
cd springboot-api && JAVA_HOME=$HOME/java17/Contents/Home mvn spring-boot:run
```
→ http://localhost:8080/api/v1

**Terminal 3 — Flutter**
```bash
cd flutter-mobile && flutter run -d chrome
```

N'oubliez pas de démarrer **MAMP** (MySQL) avant de lancer Laravel et Spring Boot.

---

## Notes techniques importantes

Ces points ont nécessité des corrections par rapport au code source original — ils sont déjà appliqués dans le projet fourni, mais sont documentés ici pour référence :

1. **Migrations** : la table `users` doit être créée avant `properties` (clé étrangère).
2. **`public/index.php`** et **`app/Http/Controllers/Controller.php`** : fichiers de base Laravel recréés (manquants dans l'archive originale).
3. **Enums Java ↔ valeurs MySQL** : les enums `PropertyType`, `PropertyStatus` et `Role` dans Spring Boot utilisent des valeurs en minuscules avec accents (`loué`, `disponible`, `admin`, etc.) pour correspondre exactement aux données stockées par Laravel/MySQL.
4. **Flutter** : les valeurs envoyées à l'API (`type`, `status`) sont en minuscules (`.toLowerCase()`), pas en majuscules.
5. **Lombok + Java** : Lombok (génération des getters/setters/builders) ne fonctionne de manière fiable qu'avec **Java 17**. D'où l'usage explicite de `JAVA_HOME=$HOME/java17/Contents/Home` pour Maven.
6. **Compte partagé** : le compte `admin@immobilier.com` / `password` fonctionne à la fois sur Laravel et sur Spring Boot (même hash bcrypt en base).

---

## Dépannage rapide

| Problème | Solution |
|---|---|
| "419 Page Expirée" sur le login Laravel | Vérifiez `APP_URL=http://localhost:8000` dans `.env`, videz le cache (`php artisan config:clear`), accédez via `localhost` et non `127.0.0.1` |
| Page blanche sur Laravel | Vérifiez que `public/index.php` et `app/Http/Controllers/Controller.php` existent |
| Erreur Lombok / "cannot find symbol" à la compilation Spring Boot | Relancez avec `JAVA_HOME=$HOME/java17/Contents/Home mvn spring-boot:run` |
| "No enum constant ... LOUE/ADMIN/etc." | Vérifiez que les valeurs des enums Java sont en minuscules et correspondent exactement aux valeurs en base (`loué` avec accent) |
| Flutter "not configured to build on the web" | `flutter create . --platforms=web --project-name immobilier_mobile` |
| `mysql: command not found` | Utilisez le binaire MAMP : `/Applications/MAMP/Library/bin/mysql80/bin/mysql -h 127.0.0.1 -P 8889 -u root -proot` |
