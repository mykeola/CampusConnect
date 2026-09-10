# CampusConnect — RESTful API Gateway

> **Formal Academic Title:** *Design and Implementation of a RESTful API Gateway for Campus Information and Third-Party Service Integration Using Laravel and MySQL*  
> **Course / Field:** Academic Data Communication & Networking / Advanced Software Engineering  
> **Architecture:** Modular Monolith using MVCS (Model, View/Resource, Controller, Service)  

---

## 1. Project Overview

CampusConnect is a high-performance **RESTful web service and application-level API Gateway** built with **Laravel 11 and MySQL**. 

The system exposes centralized campus resources (such as academic events and administrative notices) through a strictly versioned REST API (`/api/v1`) while seamlessly aggregating five external cloud services:
1. **GitHub REST API (v3):** Campus developer resources and repository metrics.
2. **Open-Meteo Weather API:** Live meteorological conditions and localized campus forecasts.
3. **JSONPlaceholder API:** Educational demonstration of HTTP verbs (GET, POST, PATCH, DELETE).
4. **X (Twitter) API (v2):** Real-time campus social updates and alerts.
5. **Google Calendar API (v3):** Academic timetable and event scheduling.

The system features **fault-tolerant aggregation** at `/api/v1/dashboard`. Failures in third-party services degrade gracefully, preventing cascading errors and delivering partial data alongside provider health metadata.

---

## 2. Academic Task Mapping

This project serves as the practical implementation and documentation for all seven academic tasks:

| Task | Academic Focus | Implementation & Evidence |
| :---: | :--- | :--- |
| **1** | **RESTful Web Services** | [`docs/01-restful-web-services.md`](file:///c:/xampp/htdocs/campus%20connect/docs/01-restful-web-services.md): REST principles, status codes, request lifecycle |
| **2** | **Conceptual Framework** | [`docs/02-conceptual-framework.md`](file:///c:/xampp/htdocs/campus%20connect/docs/02-conceptual-framework.md): Architectural flow, data flow, authentication diagrams |
| **3** | **Comparative Analysis** | [`docs/03-api-comparative-analysis.md`](file:///c:/xampp/htdocs/campus%20connect/docs/03-api-comparative-analysis.md): 13-point comparative matrix of the 5 APIs + Mapbox/Dark Sky case studies |
| **4** | **API Interaction Findings** | [`docs/04-api-integration-findings.md`](file:///c:/xampp/htdocs/campus%20connect/docs/04-api-integration-findings.md): Empirical observations, status codes, raw vs normalized payloads |
| **5** | **Tools and Technologies** | [`docs/05-api-development-tools.md`](file:///c:/xampp/htdocs/campus%20connect/docs/05-api-development-tools.md): In-depth analysis of Laravel, MySQL, Sanctum, Guzzle, Postman, Composer |
| **6** | **Laravel + MySQL REST** | [`docs/06-laravel-rest-implementation.md`](file:///c:/xampp/htdocs/campus%20connect/docs/06-laravel-rest-implementation.md): MVCS code walkthrough, database migrations, seeders |
| **7** | **Improved Gateway Architecture** | [`docs/07-proposed-architecture.md`](file:///c:/xampp/htdocs/campus%20connect/docs/07-proposed-architecture.md): Academic justification of Gateway vs fragmented direct client integrations |

Complete evidence checklist: [`docs/academic-evidence.md`](file:///c:/xampp/htdocs/campus%20connect/docs/academic-evidence.md).

---

## 3. Core Architecture: Modular Monolith + MVCS

The application breaks out of default monolithic clutter by encapsulating domain boundaries inside `app/Modules/`:

```text
app/
├── Infrastructure/
│   ├── Contracts/         # Provider abstraction interfaces (e.g. WeatherProviderInterface)
│   ├── Exceptions/        # ExternalServiceException with standardized error codes
│   └── Traits/            # ApiResponseTrait for uniform JSON envelope responses
└── Modules/
    ├── Auth/              # Registration, login, Sanctum Bearer token revocation
    ├── User/              # User entity, RBAC role checks (student, staff, admin)
    ├── Event/             # Campus events CRUD, date validation, pagination, filtering
    ├── Announcement/      # Campus news & notices CRUD, published status filters
    ├── Integration/       # 5 External API provider services, DTO normalization
    └── Dashboard/         # Fault-tolerant aggregation service & endpoint
```

### Architectural Tenets Enforced in Code:
* **Thin Controllers:** Controllers only process HTTP requests, execute Form Request validation, check policies, and delegate to services.
* **Fat Services:** All database operations, external HTTP calls, and business logic reside in `final readonly` Service classes.
* **Strict Typing:** Every PHP file begins with `declare(strict_types=1);`.
* **Zero Secrets in Code:** Credentials and tokens are managed strictly via `.env`.

---

## 4. System Requirements

* **PHP:** >= 8.2 (Developed on PHP 8.2.12)
* **Web Server:** Apache (via XAMPP) or built-in PHP development server
* **Database:** MySQL / MariaDB (via XAMPP port 3306)
* **Composer:** >= 2.0
* **Extensions Required:** `pdo_mysql`, `curl`, `mbstring`, `openssl`, `json`

---

## 5. Quick Start & Installation

### Step 1: Clone or Navigate to Directory
```bash
cd "c:\xampp\htdocs\campus connect"
```

### Step 2: Install Composer Dependencies
```bash
composer install
```

### Step 3: Environment Setup
Ensure `.env` exists and contains your database connection details:
```env
APP_NAME=CampusConnect
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=campus_connect
DB_USERNAME=root
DB_PASSWORD=
DB_COLLATION=utf8mb4_unicode_ci
```

Generate the application encryption key:
```bash
php artisan key:generate
```

### Step 4: Run Migrations and Seeders
Create the database and seed realistic test accounts, campus events, announcements, and integration metadata:
```bash
php artisan migrate:fresh --seed
```

### Step 5: Start the Development Server
```bash
php artisan serve
```
The API is now live at `http://localhost:8000/api/v1`.

---

## 6. Seeded Test Accounts

The seeder initializes four demonstration accounts with password `password`:

| Email | Password | Role | Permissions |
| :--- | :--- | :---: | :--- |
| `admin@example.test` | `password` | **admin** | Full CRUD access across all modules |
| `staff@example.test` | `password` | **staff** | Read all; Create events/announcements; Update/Delete own |
| `student@example.test` | `password` | **student** | Read-only access to events, announcements, dashboard |
| `student2@example.test` | `password` | **student** | Secondary test student account |

---

## 7. Running the Automated Test Suite

CampusConnect includes **28 comprehensive feature and unit tests** (111 assertions) running against an isolated in-memory SQLite database with mocked HTTP providers:

```bash
php artisan test
```

### Test Coverage Highlights:
* **Authentication:** Registration, unique email constraints, password hashing, token issuance, logout revocation.
* **Events & RBAC:** Role-based policies (students blocked from mutation, staff permitted, creator ownership checked, admin override).
* **Validation:** Explicit feedback when `ends_at` is before `starts_at`.
* **External Integrations:** Mocked HTTP requests testing success, timeouts, rate-limiting, and error translations.
* **Resilient Dashboard:** Verifies that external API downtime never crashes the internal dashboard.

---

## 8. API Endpoint Summary

All public routes are versioned under `/api/v1`:

```http
### Authentication
POST   /api/v1/auth/register                    # Register new user
POST   /api/v1/auth/login                       # Login and receive Bearer token
POST   /api/v1/auth/logout                      # Revoke token (Auth: Bearer)
GET    /api/v1/auth/me                          # Get user profile (Auth: Bearer)

### Events
GET    /api/v1/events                           # List events (page, per_page, location, search)
GET    /api/v1/events/{id}                      # View single event
POST   /api/v1/events                           # Create event (Auth: Staff/Admin)
PATCH  /api/v1/events/{id}                      # Update event (Auth: Owner/Admin)
DELETE /api/v1/events/{id}                      # Delete event (Auth: Owner/Admin)

### Announcements
GET    /api/v1/announcements                    # List announcements
GET    /api/v1/announcements/{id}               # View single announcement
POST   /api/v1/announcements                    # Create announcement (Auth: Staff/Admin)
PATCH  /api/v1/announcements/{id}               # Update announcement (Auth: Owner/Admin)
DELETE /api/v1/announcements/{id}               # Delete announcement (Auth: Owner/Admin)

### Dashboard Aggregation
GET    /api/v1/dashboard                        # Aggregates events, news, weather, GitHub, X

### External Integrations
GET    /api/v1/integrations/weather             # Live Open-Meteo weather
GET    /api/v1/integrations/github/repositories # GitHub developer repositories
GET    /api/v1/integrations/github/users/{user} # GitHub user profile
GET    /api/v1/integrations/x/posts             # X (Twitter) recent posts
GET    /api/v1/integrations/google/calendar/events # Google Calendar events
GET    /api/v1/integrations/jsonplaceholder/posts # JSONPlaceholder list
POST   /api/v1/integrations/jsonplaceholder/posts # JSONPlaceholder simulate create
PATCH  /api/v1/integrations/jsonplaceholder/posts/{id} # JSONPlaceholder simulate update
DELETE /api/v1/integrations/jsonplaceholder/posts/{id} # JSONPlaceholder simulate delete
```

---

## 9. Testing with Postman & OpenAPI

* **Postman Collection:** Import [`CampusConnect.postman_collection.json`](file:///c:/xampp/htdocs/campus%20connect/CampusConnect.postman_collection.json) into Postman. Includes pre-configured environment variables (`{{base_url}}`, `{{bearer_token}}`) and test scripts that automatically capture tokens upon login.
* **OpenAPI 3.0 Specification:** View or import [`openapi.yaml`](file:///c:/xampp/htdocs/campus%20connect/openapi.yaml) into Swagger Editor or API clients.

---

## 10. License & Academic Attribution

Developed as an academic demonstration of RESTful API Gateway Architecture, service-oriented internal communication, and third-party cloud integration using Laravel 11 and MySQL.
