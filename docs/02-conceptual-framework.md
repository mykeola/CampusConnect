# Task 2: Conceptual Framework of CampusConnect

## 1. System Conceptual Architecture

CampusConnect is structured as an **Application-Level RESTful API Gateway and Aggregator** implemented as a **Modular Monolith using MVCS (Model, View/Resource, Controller, Service)**.

The conceptual architecture reconciles internal campus data sources with multiple external third-party cloud services, providing a single, unified, resilient API boundary for heterogeneous clients.

```text
                        ┌────────────────────────────────────────┐
                        │                CLIENTS                 │
                        │    Web Browser   Mobile App   Postman  │
                        └───────────────────┬────────────────────┘
                                            │
                                            ▼  HTTP/HTTPS Requests (JSON / Bearer)
                        ┌────────────────────────────────────────┐
                        │     CampusConnect API Gateway (/v1)    │
                        │    - Route Dispatcher                  │
                        │    - Authentication Middleware         │
                        │    - Rate Limiting & CORS Filter       │
                        └───────────────────┬────────────────────┘
                                            │
                                            ▼
                        ┌────────────────────────────────────────┐
                        │       Thin Final Controllers           │
                        │    - Request Validation (FormRequests) │
                        │    - Authorization Checks (Policies)   │
                        │    - HTTP Response Mapping             │
                        └───────────────────┬────────────────────┘
                                            │
                                            ▼
                        ┌────────────────────────────────────────┐
                        │       Domain Service Layer (MVCS)      │
                        │    - AuthService                       │
                        │    - EventService                      │
                        │    - AnnouncementService               │
                        │    - DashboardService (Aggregator)     │
                        └──────────┬──────────────────┬──────────┘
                                   │                  │
               ┌───────────────────┘                  └───────────────────┐
               ▼                                                          ▼
┌──────────────────────────────┐                         ┌─────────────────────────────────┐
│     Internal Persistence     │                         │   External Provider Services    │
│  - Eloquent ORM Models       │                         │  - GitHubService                │
│  - Database Transactions     │                         │  - OpenMeteoService             │
│  - Database Indexes          │                         │  - JsonPlaceholderService       │
│  - User/Event/Announcement   │                         │  - XService                     │
└──────────────┬───────────────┘                         │  - GoogleCalendarService        │
               │                                         └────────────────┬────────────────┘
               ▼                                                          │
   ┌───────────────────────┐                                              ▼
   │  MySQL Relational DB  │                         ┌─────────────────────────────────────────┐
   │  (InnoDB Engine)      │                         │         External Third-Party APIs       │
   └───────────────────────┘                         │  GitHub   Weather    JSONPlaceholder    │
                                                     │     X       Google Calendar             │
                                                     └─────────────────────────────────────────┘
```

---

## 2. Request and Execution Flow

The system processes incoming interactions through strict unidirectional stages:

1. **Client Request Dispatch:** A client initiates an HTTP request (e.g. `GET /api/v1/dashboard`).
2. **Gateway Middleware Inspection:**
   - CORS validation handles cross-origin requests.
   - For protected endpoints, Sanctum verifies the `Authorization: Bearer {token}` against the `personal_access_tokens` table.
3. **Form Request Validation:** Input parameters are intercepted by dedicated Form Request classes (`CreateEventRequest`, `RegisterRequest`). If validation fails, an RFC-compliant `422 Unprocessable Entity` JSON response is immediately returned.
4. **Controller Delegation:** Controllers are thin and read-only. They execute authorization policies (e.g., `Gate::authorize('create', Event::class)`) and delegate all processing to the appropriate service class.
5. **Service Layer Execution:**
   - **Internal Logic:** The service initiates a database query via Eloquent with eager loading (`with()`) to prevent N+1 overhead, or executes a mutation inside a `DB::transaction()`.
   - **External Integration:** Provider services invoke external endpoints using Laravel's HTTP client with explicit timeouts, connection recovery, and response normalization.
6. **Data Normalization:** Raw third-party data is sanitized and converted into immutable Data Transfer Objects (DTOs) such as `WeatherData` or `GitHubRepoData`.
7. **Resource Transformation:** Domain entities are converted into API Resources (`EventResource`, `AnnouncementResource`) that mask sensitive internal database attributes.
8. **JSON Serialization:** The controller returns a standardized JSON envelope with appropriate HTTP status codes (200, 201, 403, 404, 503).

---

## 3. Authentication & Security Architecture

```text
Registration / Login:
[ Client ] ────────── POST /api/v1/auth/login ──────────► [ AuthController ]
                                                                   │
                                                                   ▼
                                                            [ AuthService ]
                                                                   │
                                                        Verify Bcrypt Hash
                                                                   │
                                                                   ▼
[ Client ] ◄────── 200 OK + Bearer {token} ──────── [ Sanctum Token Generator ]

Subsequent Protected Requests:
[ Client ] ── Authorization: Bearer {token} ────────► [ Sanctum Middleware ]
                                                               │
                                                               ▼
                                                      Token Validated in DB
                                                               │
                                                               ▼
                                                     User Bound to Request
```

### Authorization (Role-Based Access Control)
CampusConnect establishes three explicit user roles:
* **Student:** Read-only access to events, announcements, dashboard, and public integrations.
* **Staff:** Read access to all resources; create events and announcements; update and delete own created resources.
* **Admin:** Unrestricted CRUD access to all campus resources, user management, and system integrations.

Authorization logic is decoupled from controllers using dedicated Model Policies (`EventPolicy`, `AnnouncementPolicy`).

---

## 4. Fault-Tolerant Aggregation Architecture

The flagship conceptual innovation in CampusConnect is the **Dashboard Aggregation Layer** (`DashboardService`). In traditional architectures, a client device must make 6 to 10 independent roundtrips over cellular connections to assemble an interface. 

CampusConnect executes this aggregation on the server:
* **Internal queries** are executed concurrently against MySQL.
* **External APIs** are queried with bounded timeouts (typically 10 seconds).
* **Fault Isolation:** External service failures are trapped locally using `try-catch` blocks and logged. The failure of an optional provider (such as X or Google Calendar) never cascades into a fatal 500 error; instead, the dashboard degrades gracefully and reports provider availability in `meta.providers`.
