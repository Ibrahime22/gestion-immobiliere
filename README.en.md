# 🏢 Property Management System

[Français](README.md) · **English**

Property management platform (properties, tenants, leases, payments) built with **three technologies around one shared MySQL database**: a **Laravel** web dashboard, a **Spring Boot** REST API secured with JWT, and a **Flutter** mobile app that can connect to either backend.

Third-year Bachelor's project in computer engineering, Université Gamal Abdel Nasser de Conakry (Laravel / JEE / Spring Boot course), by **Ibrahima Diallo**.

| Dashboard (Laravel) | Properties | Flutter app |
|---|---|---|
| ![Dashboard](docs/captures/immobilier-dashboard.png) | ![Properties](docs/captures/immobilier-properties.png) | ![Flutter](docs/captures/immobilier-flutter.png) |

**Technologies**: Laravel 11 (PHP 8.3, Blade, Bootstrap, Sanctum, Chart.js) · Spring Boot 3.2 (Java 17, Spring Security, JWT, JPA/Hibernate) · Flutter 3.19 (Dart) · MySQL

## Project structure

```
immobilier/
├── laravel-dashboard/   → Web dashboard (Laravel + Blade + Bootstrap)
├── springboot-api/      → REST API (Spring Boot + Spring Security + JWT)
└── flutter-mobile/      → Mobile app (Flutter, property CRUD)
```

All three apps share the `immobilier_db` MySQL database. The main table is `properties`; the others are `tenants`, `contracts`, `payments` and `users`.

```sql
CREATE DATABASE immobilier_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 1. Laravel dashboard

```bash
cd laravel-dashboard
composer install
cp .env.example .env
php artisan key:generate
# set DB_DATABASE=immobilier_db and your MySQL credentials in .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://localhost:8000 (demo account: `admin@immobilier.com` / `password`).

Features: statistics dashboard (Chart.js charts), full CRUD for properties, tenants, leases and payments, automatic references (`REF-2026-0001`) and lease numbers, payment schedule generated when a lease becomes active, filters and search on every list.

## 2. Spring Boot API

The MySQL password and the JWT key are not in the repository. Set them before starting:

```bash
cd springboot-api
export DB_PASSWORD=your_mysql_password
export JWT_SECRET=a_long_secret_key_of_at_least_32_characters
mvn clean install
mvn spring-boot:run
```

API at http://localhost:8080/api/v1

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/v1/auth/login` | Log in (returns a JWT) |
| POST | `/api/v1/auth/register` | Register a manager |
| GET | `/api/v1/auth/me` | Current user profile |
| GET | `/api/v1/properties` | Paginated list + filters (search, type, status, city) |
| GET | `/api/v1/properties/{id}` | Property details |
| POST | `/api/v1/properties` | Create a property |
| PUT | `/api/v1/properties/{id}` | Update a property |
| DELETE | `/api/v1/properties/{id}` | Delete (soft delete) |
| GET | `/api/v1/properties/stats` | Statistics (by status, by type) |

Every `/api/v1/properties/**` route requires `Authorization: Bearer <token>`.

## 3. Flutter mobile app

```bash
cd flutter-mobile
flutter pub get
flutter run
```

Set `baseUrl` in `lib/services/api_service.dart` (`10.0.2.2` for the Android emulator, `localhost` for the iOS simulator or web, your local IP for a real device).

Features: JWT login (token kept with `shared_preferences`), property list with search, filters and infinite scrolling, create, view, edit and delete with confirmation.

## Architecture

```
Laravel dashboard ──┐
                    ├──▶ MySQL immobilier_db
Spring Boot API ────┘
      │ REST (JSON)
      ▼
Flutter mobile app
```

Step-by-step macOS installation (in French): [docs/INSTALLATION-macOS.md](docs/INSTALLATION-macOS.md).

## License

[MIT](LICENSE)

## Author

**Ibrahima Diallo** · [GitHub](https://github.com/Ibrahime22) · [LinkedIn](https://www.linkedin.com/in/ibrahima-diallo-31b52b160) · [Portfolio](https://portfolio-ibrahima-diallo.vercel.app)
