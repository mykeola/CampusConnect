# CampusConnect --- RESTful API Gateway

## Antigravity Build Specification

> **Purpose:** This document is the authoritative implementation
> specification for building the CampusConnect academic project.
> Antigravity must use this document as the source of truth and
> implement the system exactly as described unless a technical
> constraint requires a small adaptation. Any adaptation must preserve
> the architecture, seven-task academic coverage, API-first design, and
> security requirements.

------------------------------------------------------------------------

# 1. Project Identity

## Project Name

**CampusConnect**

## Formal Academic Title

**Design and Implementation of a RESTful API Gateway for Campus
Information and Third-Party Service Integration Using Laravel and
MySQL**

## Project Type

Academic Data Communication & Networking / Software Development project.

## Primary Goal

Build a **RESTful web service using Laravel and MySQL** that:

1.  Provides campus information and services through a versioned REST
    API.
2.  Demonstrates REST architectural principles.
3.  Demonstrates HTTP methods and JSON data exchange.
4.  Demonstrates authentication and authorization.
5.  Consumes and integrates at least five external APIs.
6.  Uses a **Modular Monolith + MVCS** architecture.
7.  Uses a **service layer** so controllers remain thin and modules
    communicate through services.
8.  Aggregates information from multiple internal and external services
    through a unified dashboard endpoint.
9.  Provides enough documentation and implementation evidence to satisfy
    all seven tasks in the project brief.

------------------------------------------------------------------------

# 2. Non-Negotiable Architectural Decision

The application MUST be a:

> **Modular Monolith using MVCS (Model, View/Resource, Controller,
> Service).**

It MUST NOT be implemented as microservices.

The application is deployed as one Laravel application, but its internal
business domains are isolated into modules.

The architecture must follow:

``` text
Client
  |
  v
API Routes
  |
  v
Controller
  |
  v
Service
  |
  +--------------------+
  |                    |
  v                    v
Models/Repositories   External API Services
  |                    |
  v                    v
MySQL              GitHub / Google / X /
                   Open-Meteo / JSONPlaceholder
  |
  v
API Resource
  |
  v
JSON Response
```

## Core rule

Controllers MUST NOT contain business logic.

Controllers MUST NOT directly call third-party APIs.

Controllers MUST delegate business operations to services.

Example:

``` text
EventController
    |
    v
EventService
    |
    v
Event Model
    |
    v
MySQL
```

External integration:

``` text
IntegrationController
    |
    v
GitHubService
    |
    v
GitHub REST API
```

Dashboard aggregation:

``` text
DashboardController
    |
    v
DashboardService
    |
    +--> EventService
    +--> AnnouncementService
    +--> GitHubService
    +--> OpenMeteoService
    +--> XService
    +--> GoogleCalendarService
```

------------------------------------------------------------------------

# 3. Technology Stack

Use the latest stable Laravel version compatible with the development
environment.

## Required

-   Laravel
-   PHP
-   MySQL
-   Composer
-   Laravel Sanctum
-   Laravel HTTP Client
-   Eloquent ORM
-   PHPUnit/Pest according to the Laravel default/testing setup
-   Git
-   Postman-compatible API
-   JSON
-   REST over HTTP/HTTPS

## Documentation

Include:

-   Markdown documentation
-   API endpoint documentation
-   Architecture documentation
-   API comparison documentation
-   Setup instructions
-   Environment-variable documentation
-   Postman collection if practical
-   OpenAPI/Swagger documentation if practical

## Frontend

A full frontend is NOT required.

The primary deliverable is the RESTful API.

Postman/cURL/API documentation must be sufficient to demonstrate the
system.

------------------------------------------------------------------------

# 4. External API Stack

The project must demonstrate interaction with at least these five
APIs/services.

## 4.1 GitHub REST API

Purpose:

-   Retrieve public repository information.
-   Retrieve public user information.
-   Demonstrate authenticated third-party REST API requests.

Authentication:

-   GitHub personal access token where required/appropriate.
-   Token MUST be stored in `.env`.
-   NEVER hard-code the token.

Service:

``` text
GitHubService
```

Example internal endpoints:

``` http
GET /api/v1/integrations/github/repositories
GET /api/v1/integrations/github/users/{username}
```

------------------------------------------------------------------------

## 4.2 Google Calendar API

Purpose:

-   Demonstrate calendar/event integration.
-   Demonstrate OAuth 2.0.
-   Retrieve calendar events.
-   Optionally create an event when Google credentials are configured.

Authentication:

-   OAuth 2.0.

Service:

``` text
GoogleCalendarService
```

Example:

``` http
GET /api/v1/integrations/google/calendar/events
```

The implementation MUST degrade gracefully when Google OAuth credentials
have not been configured.

Do not make the entire application unusable because Google credentials
are missing.

------------------------------------------------------------------------

## 4.3 X API

Purpose:

-   Demonstrate another protected REST API.
-   Retrieve relevant public X data according to the permissions
    available to the developer account.
-   Demonstrate bearer-token authentication.

Service:

``` text
XService
```

Example:

``` http
GET /api/v1/integrations/x/posts
```

The implementation MUST gracefully handle unavailable permissions, quota
restrictions, or missing credentials.

Never hard-code credentials.

------------------------------------------------------------------------

## 4.4 Open-Meteo API

Purpose:

-   Provide weather information.
-   Demonstrate an external REST API that does not require an API key
    for ordinary non-commercial usage.
-   Demonstrate JSON response processing.

Service:

``` text
OpenMeteoService
```

Example:

``` http
GET /api/v1/integrations/weather
```

Use configurable coordinates in environment/configuration rather than
hard-coding campus coordinates throughout the code.

Suggested configuration:

``` env
CAMPUS_LATITUDE=
CAMPUS_LONGITUDE=
```

------------------------------------------------------------------------

## 4.5 JSONPlaceholder

Purpose:

-   Demonstrate a simple public REST API.
-   Demonstrate HTTP GET/POST/PATCH/DELETE interaction.
-   Provide a reliable educational/testing integration.

Service:

``` text
JsonPlaceholderService
```

Example:

``` http
GET /api/v1/integrations/jsonplaceholder/posts
GET /api/v1/integrations/jsonplaceholder/posts/{id}
POST /api/v1/integrations/jsonplaceholder/posts
PATCH /api/v1/integrations/jsonplaceholder/posts/{id}
DELETE /api/v1/integrations/jsonplaceholder/posts/{id}
```

Because JSONPlaceholder is a mock/testing service, document that
mutations are simulated rather than persistent.

------------------------------------------------------------------------

# 5. APIs Explicitly Not Required

## Mapbox

Do NOT make Mapbox a required dependency.

Reason: the project must not depend on a payment card or a provider
whose account setup blocks development.

If location functionality is desired in future, it can be added as an
optional integration.

## Facebook/Instagram

Do NOT make Facebook/Instagram a required dependency.

Reason: access/review status can delay development.

They may be discussed as APIs considered during research, but
CampusConnect MUST function completely without them.

## Dark Sky

Dark Sky MUST NOT be implemented as an active integration.

Use it in the academic comparison/documentation as a case study of API
lifecycle/deprecation, if useful.

Open-Meteo is the practical weather integration.

------------------------------------------------------------------------

# 6. Application Modules

Create the following modules:

``` text
app/
└── Modules/
    ├── Auth/
    ├── User/
    ├── Event/
    ├── Announcement/
    ├── Integration/
    └── Dashboard/
```

Each module should have a consistent internal structure.

Recommended:

``` text
Module/
├── Controllers/
├── Requests/
├── Services/
├── Models/
├── Resources/
├── Routes/
└── DTOs/
```

Only create directories that are actually needed, but preserve the
architectural boundaries.

------------------------------------------------------------------------

# 7. Module Responsibilities

## Auth Module

Responsible for:

-   Registration
-   Login
-   Logout
-   Current authenticated user
-   Token creation/revocation

Suggested files:

``` text
AuthController
RegisterRequest
LoginRequest
AuthService
UserResource
```

------------------------------------------------------------------------

## User Module

Responsible for:

-   User profile
-   User retrieval
-   Role-related operations

Suggested roles:

``` text
student
staff
admin
```

Use Laravel authorization/policies rather than scattering role checks
throughout controllers.

------------------------------------------------------------------------

## Event Module

Responsible for:

-   Create events
-   List events
-   View an event
-   Update events
-   Delete events
-   Upcoming events

Files:

``` text
EventController
EventService
CreateEventRequest
UpdateEventRequest
EventResource
Event
```

------------------------------------------------------------------------

## Announcement Module

Responsible for:

-   Create announcements
-   List announcements
-   View announcements
-   Update announcements
-   Delete announcements

Files:

``` text
AnnouncementController
AnnouncementService
CreateAnnouncementRequest
UpdateAnnouncementRequest
AnnouncementResource
Announcement
```

------------------------------------------------------------------------

## Integration Module

Responsible for all third-party API communication.

Services:

``` text
GitHubService
GoogleCalendarService
XService
OpenMeteoService
JsonPlaceholderService
```

Controllers:

``` text
IntegrationController
```

Do not put provider-specific HTTP logic in the controller.

------------------------------------------------------------------------

## Dashboard Module

Responsible for API aggregation.

Files:

``` text
DashboardController
DashboardService
DashboardResource
```

The dashboard service should call internal and external services and
normalize their output into one consistent JSON response.

------------------------------------------------------------------------

# 8. MVCS Responsibilities

## Model

Models represent persistent application data.

Examples:

``` text
User
Event
Announcement
```

Use Eloquent relationships where appropriate.

------------------------------------------------------------------------

## View / Resource

This is an API application, so use Laravel API Resources instead of
Blade views for the primary API response layer.

Examples:

``` text
UserResource
EventResource
AnnouncementResource
DashboardResource
```

Resources MUST control the public JSON representation.

Do not expose sensitive database fields such as password hashes.

------------------------------------------------------------------------

## Controller

Controllers:

-   Receive HTTP requests.
-   Validate through Form Requests.
-   Call services.
-   Return Resources/JSON.
-   Handle HTTP-level concerns.

Controllers MUST be thin.

Example:

``` php
public function store(CreateEventRequest $request)
{
    $event = $this->eventService->create(
        $request->validated()
    );

    return new EventResource($event);
}
```

Do not put complex logic in this controller.

------------------------------------------------------------------------

## Service

Services contain application/business logic.

Examples:

``` text
EventService
AnnouncementService
AuthService
DashboardService
GitHubService
GoogleCalendarService
XService
OpenMeteoService
JsonPlaceholderService
```

------------------------------------------------------------------------

# 9. Service Communication Rules

This is a major architectural requirement.

## Rule 1

Controllers communicate with services.

## Rule 2

Services may communicate with models and infrastructure.

## Rule 3

External APIs are accessed through dedicated provider services.

## Rule 4

Dashboard aggregation happens in `DashboardService`.

## Rule 5

Avoid direct cross-module model manipulation.

Bad:

``` php
DashboardController -> Event::query()
```

Preferred:

``` text
DashboardController
    -> DashboardService
        -> EventService
```

The exact implementation may use read-only service methods for
aggregation where appropriate.

## Rule 6

External providers must be isolated so replacing a provider does not
require rewriting the entire application.

------------------------------------------------------------------------

# 10. Database Design

Use MySQL.

## users

Fields:

``` text
id
name
email
password
role
email_verified_at
remember_token
created_at
updated_at
```

Role:

``` text
student
staff
admin
```

------------------------------------------------------------------------

## events

Fields:

``` text
id
title
description
location
starts_at
ends_at
created_by
created_at
updated_at
```

Relationship:

``` text
Event belongsTo User as creator
User hasMany Events
```

------------------------------------------------------------------------

## announcements

Fields:

``` text
id
title
content
published_at
created_by
created_at
updated_at
```

Relationship:

``` text
Announcement belongsTo User as creator
User hasMany Announcements
```

------------------------------------------------------------------------

## api_integrations

Optional but recommended for demonstrating provider status/metadata.

Fields:

``` text
id
provider
name
status
last_synced_at
created_at
updated_at
```

Do NOT store API secrets in this table.

Secrets belong in environment configuration.

------------------------------------------------------------------------

# 11. Authentication

Use Laravel Sanctum.

Authentication flow:

``` text
POST /api/v1/auth/register
        |
        v
Create User
        |
        v
Hash Password
        |
        v
Create Sanctum Token
        |
        v
Return JSON
```

Login:

``` text
POST /api/v1/auth/login
        |
        v
Validate Credentials
        |
        v
Create Token
        |
        v
Return Bearer Token
```

Authenticated request:

``` http
Authorization: Bearer {token}
```

Logout:

``` http
POST /api/v1/auth/logout
```

Revoke the current token.

------------------------------------------------------------------------

# 12. Security Requirements

Implement:

-   Password hashing.
-   Request validation.
-   Authentication middleware.
-   Authorization/policies.
-   Rate limiting where appropriate.
-   Secure environment variables.
-   No secrets in Git.
-   Consistent error handling.
-   HTTPS assumed for production.
-   Appropriate CORS configuration.
-   Mass-assignment protection.
-   Avoid exposing internal exceptions in production.
-   Validate external API responses before trusting them.
-   Sensible timeouts for external HTTP calls.
-   Graceful handling of third-party failures.

Never place:

``` text
API keys
OAuth secrets
Bearer tokens
database passwords
```

directly in source code.

Use `.env`.

Provide `.env.example` containing variable names but no real secrets.

------------------------------------------------------------------------

# 13. API Versioning

All public endpoints MUST use:

``` text
/api/v1
```

Examples:

``` text
/api/v1/events
/api/v1/announcements
/api/v1/dashboard
```

Explain in documentation that versioning allows future breaking changes
without immediately breaking existing clients.

------------------------------------------------------------------------

# 14. REST Endpoint Specification

## Authentication

``` http
POST /api/v1/auth/register
POST /api/v1/auth/login
POST /api/v1/auth/logout
GET  /api/v1/auth/me
```

------------------------------------------------------------------------

## Events

``` http
GET    /api/v1/events
GET    /api/v1/events/{event}
POST   /api/v1/events
PATCH  /api/v1/events/{event}
DELETE /api/v1/events/{event}
```

------------------------------------------------------------------------

## Announcements

``` http
GET    /api/v1/announcements
GET    /api/v1/announcements/{announcement}
POST   /api/v1/announcements
PATCH  /api/v1/announcements/{announcement}
DELETE /api/v1/announcements/{announcement}
```

------------------------------------------------------------------------

## Dashboard

``` http
GET /api/v1/dashboard
```

------------------------------------------------------------------------

## GitHub

``` http
GET /api/v1/integrations/github/repositories
GET /api/v1/integrations/github/users/{username}
```

------------------------------------------------------------------------

## Weather

``` http
GET /api/v1/integrations/weather
```

Optional query parameters:

``` text
latitude
longitude
```

If omitted, use configured campus coordinates.

------------------------------------------------------------------------

## X

``` http
GET /api/v1/integrations/x/posts
```

Provider-specific parameters should be documented according to the
currently available X API access.

------------------------------------------------------------------------

## Google Calendar

``` http
GET /api/v1/integrations/google/calendar/events
```

Optional:

``` http
POST /api/v1/integrations/google/calendar/events
```

Only expose write operations when OAuth permissions are properly
configured.

------------------------------------------------------------------------

## JSONPlaceholder

``` http
GET    /api/v1/integrations/jsonplaceholder/posts
GET    /api/v1/integrations/jsonplaceholder/posts/{id}
POST   /api/v1/integrations/jsonplaceholder/posts
PATCH  /api/v1/integrations/jsonplaceholder/posts/{id}
DELETE /api/v1/integrations/jsonplaceholder/posts/{id}
```

------------------------------------------------------------------------

# 15. HTTP Semantics

Use HTTP methods according to REST semantics.

``` text
GET     Retrieve
POST    Create
PATCH   Partially update
DELETE  Delete
```

Use appropriate response codes.

Minimum:

``` text
200 OK
201 Created
204 No Content
400 Bad Request
401 Unauthorized
403 Forbidden
404 Not Found
422 Unprocessable Entity
429 Too Many Requests
500 Internal Server Error
502 Bad Gateway
503 Service Unavailable
```

For an external provider failure, do not pretend the provider returned a
successful result.

Example:

``` json
{
    "success": false,
    "message": "GitHub service is temporarily unavailable.",
    "error": {
        "code": "EXTERNAL_SERVICE_UNAVAILABLE",
        "provider": "github"
    }
}
```

------------------------------------------------------------------------

# 16. Standard JSON Response Structure

Use a consistent API response format.

Successful collection:

``` json
{
    "success": true,
    "data": [],
    "meta": {}
}
```

Successful single resource:

``` json
{
    "success": true,
    "data": {}
}
```

Error:

``` json
{
    "success": false,
    "message": "Validation failed.",
    "error": {
        "code": "VALIDATION_ERROR"
    },
    "errors": {}
}
```

Do not expose stack traces or secrets in production responses.

------------------------------------------------------------------------

# 17. Dashboard Aggregation

This is the signature feature.

Endpoint:

``` http
GET /api/v1/dashboard
```

It should aggregate:

-   Upcoming campus events.
-   Recent announcements.
-   Weather.
-   GitHub developer resources.
-   X social updates where credentials/access are available.
-   Google Calendar events where OAuth is configured.

Example:

``` json
{
    "success": true,
    "data": {
        "announcements": [],
        "upcoming_events": [],
        "weather": {
            "temperature": 27,
            "condition": "Partly cloudy"
        },
        "developer_resources": [],
        "social_updates": [],
        "calendar_events": []
    }
}
```

## Important resilience rule

One failed external provider MUST NOT cause the entire dashboard to
crash.

Example:

``` json
{
    "success": true,
    "data": {
        "announcements": [],
        "upcoming_events": [],
        "weather": {},
        "developer_resources": [],
        "social_updates": [],
        "calendar_events": []
    },
    "meta": {
        "providers": {
            "github": "available",
            "weather": "available",
            "x": "unavailable",
            "google_calendar": "not_configured"
        }
    }
}
```

This demonstrates resilient API aggregation.

------------------------------------------------------------------------

# 18. External HTTP Client Design

Use Laravel's HTTP client.

Every provider service should:

1.  Build the request.
2.  Add authentication.
3.  Set sensible timeout.
4.  Send request.
5.  Check status.
6.  Parse JSON.
7.  Normalize the response.
8.  Throw/return a controlled application-level failure.
9.  Log useful diagnostics without logging secrets.

Do not scatter raw `Http::get()` calls throughout controllers.

Preferred:

``` text
GitHubService
GoogleCalendarService
XService
OpenMeteoService
JsonPlaceholderService
```

------------------------------------------------------------------------

# 19. Configuration

Create configuration entries for third-party providers.

Suggested `.env.example`:

``` env
APP_NAME=CampusConnect
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=campus_connect
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost

GITHUB_TOKEN=

X_BEARER_TOKEN=

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=

CAMPUS_LATITUDE=
CAMPUS_LONGITUDE=
```

Never commit `.env`.

------------------------------------------------------------------------

# 20. API Provider Abstraction

Use interfaces/contracts where they materially improve maintainability.

For example:

``` text
app/Infrastructure/Contracts/
```

Possible contracts:

``` text
WeatherProviderInterface
SocialProviderInterface
CalendarProviderInterface
```

Example:

``` php
interface WeatherProviderInterface
{
    public function currentWeather(
        float $latitude,
        float $longitude
    ): array;
}
```

Then:

``` text
WeatherProviderInterface
        |
        v
OpenMeteoService
```

This makes it possible to replace Open-Meteo later without rewriting
consumers.

Do not create abstractions merely for ceremony. Use them where they
provide a clear architectural benefit.

------------------------------------------------------------------------

# 21. Validation

Use Laravel Form Requests.

Required:

``` text
RegisterRequest
LoginRequest
CreateEventRequest
UpdateEventRequest
CreateAnnouncementRequest
UpdateAnnouncementRequest
```

Examples:

Event:

``` text
title       required|string|max:255
description nullable|string
location    nullable|string|max:255
starts_at   required|date
ends_at     required|date|after:starts_at
```

Announcement:

``` text
title        required|string|max:255
content      required|string
published_at nullable|date
```

------------------------------------------------------------------------

# 22. Authorization

Use policies or gates.

Minimum intended access:

``` text
Student:
- Read events
- Read announcements
- Use available integrations

Staff:
- Read events
- Create events
- Update own events
- Create announcements
- Update own announcements

Admin:
- Full management
```

Do not rely only on hidden frontend controls.

Authorization MUST be enforced server-side.

------------------------------------------------------------------------

# 23. Pagination and Filtering

For collection endpoints, implement pagination.

Example:

``` http
GET /api/v1/events?page=1&per_page=15
```

Optional filters:

``` text
starts_before
starts_after
location
```

Use safe maximum page sizes.

Example:

``` text
default = 15
maximum = 100
```

Document the pagination response.

------------------------------------------------------------------------

# 24. Database Seeders

Create seed data for demonstration.

Seed:

-   At least one admin.
-   At least one staff user.
-   At least two students.
-   Several events.
-   Several announcements.

Do not use real people's private data.

Provide clear local-development credentials in documentation only if
they are deliberately seeded test accounts, e.g.:

``` text
admin@example.test
staff@example.test
student@example.test
```

Use obvious development-only passwords.

------------------------------------------------------------------------

# 25. Testing Requirements

Create automated tests for important functionality.

Minimum:

## Authentication

-   Registration works.
-   Login works.
-   Invalid credentials fail.
-   Protected endpoint rejects unauthenticated requests.
-   Logout revokes token.

## Events

-   List events.
-   Create event.
-   Validation failure.
-   Retrieve event.
-   Update event.
-   Delete event.
-   Authorization rules.

## Announcements

Same basic CRUD/authorization coverage.

## Integrations

Use mocked HTTP responses where appropriate.

Do NOT make automated tests dependent on live third-party API
availability.

Test:

``` text
successful provider response
provider error
timeout
malformed/unexpected response
missing credentials
```

## Dashboard

Test:

-   Successful aggregation.
-   Partial provider failure.
-   Missing optional provider credentials.
-   Internal database data still appears.

------------------------------------------------------------------------

# 26. API Testing

Provide a Postman collection or equivalent request documentation.

The collection should demonstrate:

1.  Register.
2.  Login.
3.  Save/use Bearer token.
4.  Create event.
5.  List events.
6.  Update event.
7.  Delete event.
8.  Create announcement.
9.  List announcements.
10. GitHub integration.
11. Weather integration.
12. X integration.
13. Google Calendar integration.
14. JSONPlaceholder integration.
15. Dashboard aggregation.
16. Unauthorized request.
17. Validation error.
18. Not-found response.
19. External provider failure where testable.

------------------------------------------------------------------------

# 27. Documentation Requirements

Create a `/docs` directory.

Required documents:

``` text
docs/
├── 01-restful-web-services.md
├── 02-conceptual-framework.md
├── 03-api-comparative-analysis.md
├── 04-api-integration-findings.md
├── 05-api-development-tools.md
├── 06-laravel-rest-implementation.md
├── 07-proposed-architecture.md
├── architecture.md
├── api-reference.md
└── testing.md
```

Also create:

``` text
README.md
```

------------------------------------------------------------------------

# 28. TASK 1 --- RESTful Web Services

The documentation MUST explain:

## What is REST?

Representational State Transfer.

Explain REST as an architectural style for distributed systems.

## REST principles/constraints

Cover:

1.  Client-server.
2.  Statelessness.
3.  Cacheability.
4.  Uniform interface.
5.  Layered system.
6.  Code-on-demand as an optional constraint.

## REST resources

Explain resources such as:

``` text
/events
/announcements
/users
```

## HTTP methods

Explain:

``` text
GET
POST
PUT
PATCH
DELETE
```

## HTTP status codes

Explain appropriate status codes.

## JSON

Explain why JSON is commonly used for RESTful APIs.

## Authentication

Explain:

-   Bearer tokens.
-   OAuth 2.0.
-   API keys/tokens.
-   Laravel Sanctum.

## REST request lifecycle

Show:

``` text
Client
  |
HTTP Request
  |
Router
  |
Controller
  |
Service
  |
Model/External API
  |
Resource
  |
JSON Response
```

The documentation should connect theory directly to CampusConnect.

------------------------------------------------------------------------

# 29. TASK 2 --- Conceptual Framework

Create a conceptual framework diagram/documentation.

Required architecture:

``` text
                    CLIENTS
             ┌────────┼────────┐
             │        │        │
          Browser   Mobile   Postman
             │        │        │
             └────────┼────────┘
                      |
                      v
              CampusConnect API
                      |
                 API /v1
                      |
                 Controllers
                      |
                   Services
                 /         \
                /           \
               v             v
            MySQL       External APIs
                           |
        ┌──────────┬───────┼────────┬──────────┐
        v          v       v        v          v
     GitHub     Google     X     Open-Meteo  JSONPlaceholder
                Calendar
```

Explain:

-   Data flow.
-   Request flow.
-   Authentication.
-   Service layer.
-   Database.
-   External API integration.
-   JSON exchange.

------------------------------------------------------------------------

# 30. TASK 3 --- Comparative Analysis of Five APIs

Create a comparative analysis of:

1.  GitHub REST API.
2.  Google Calendar API.
3.  X API.
4.  Open-Meteo API.
5.  JSONPlaceholder API.

Compare:

``` text
Provider
Purpose
REST support
HTTP methods
Authentication
Response format
Request format
Typical endpoints
Rate limits/usage considerations
Strengths
Weaknesses
Use in CampusConnect
Integration complexity
```

Also mention:

``` text
Mapbox — considered but not used because it was not suitable for this project's development constraints.
Facebook/Instagram — considered but not required because access/review status may delay development.
Dark Sky — historical/deprecation case study rather than an active dependency.
```

Do not invent current pricing or access rules. Where current provider
policies matter, reference official provider documentation.

------------------------------------------------------------------------

# 31. TASK 4 --- Document Findings From API Interaction

For each API, document an actual interaction.

For each provider show:

``` text
Endpoint
HTTP Method
Authentication
Request
Response
Status Code
JSON Structure
Laravel Service Used
Observed Behavior
Advantages
Limitations
```

Example:

``` text
GET GitHub repositories
        |
        v
GitHubService
        |
        v
GitHub REST API
        |
        v
JSON
        |
        v
Normalized CampusConnect response
```

Include screenshots in the final report/presentation if the student
supplies them.

Do not fabricate screenshots.

------------------------------------------------------------------------

# 32. TASK 5 --- Tools and Technologies

Document:

## Laravel

Purpose: - REST API framework. - Routing. - Controllers. - Validation. -
Authentication. - Eloquent. - HTTP client.

## MySQL

Purpose: - Persistent relational storage.

## Laravel Sanctum

Purpose: - API authentication/token management.

## Laravel HTTP Client

Purpose: - External REST API communication.

## Postman

Purpose: - API testing.

## Git/GitHub

Purpose: - Version control and collaboration.

## Composer

Purpose: - PHP dependency management.

## OpenAPI/Swagger

Purpose: - API documentation.

For each tool discuss:

``` text
Purpose
Features
Advantages
Applications in CampusConnect
```

------------------------------------------------------------------------

# 33. TASK 6 --- Laravel + MySQL REST Implementation

The application MUST visibly demonstrate:

``` text
Laravel
+
MySQL
+
REST
+
HTTP
+
JSON
```

Demonstrate:

``` http
GET
POST
PATCH
DELETE
```

through the Events and Announcements modules.

Show:

``` text
Route
  |
Controller
  |
Service
  |
Model
  |
MySQL
  |
Resource
  |
JSON
```

Also demonstrate Laravel consuming external APIs.

------------------------------------------------------------------------

# 34. TASK 7 --- Improved RESTful Architecture

The documentation MUST explicitly propose why the CampusConnect
architecture can compete with/improve upon the reviewed solutions.

The argument:

Instead of forcing every client to integrate with multiple independent
services:

``` text
Mobile App
  |
  +--> GitHub
  +--> Google
  +--> X
  +--> Weather
  +--> Campus Database
```

CampusConnect provides:

``` text
Mobile App
     |
     v
CampusConnect REST API
     |
     +--> Campus Database
     |
     +--> GitHub
     +--> Google Calendar
     +--> X
     +--> Open-Meteo
```

Benefits:

-   One client-facing API.
-   Consistent JSON format.
-   Centralized authentication.
-   Centralized validation.
-   Centralized authorization.
-   Centralized logging.
-   Provider abstraction.
-   Easier client development.
-   Easier replacement of external providers.
-   Better resilience.
-   Consistent error handling.
-   API versioning.
-   Reduced coupling between clients and third-party providers.

------------------------------------------------------------------------

# 35. Architectural Flow Required in Task 7

Document the following:

``` text
                     ┌──────────────────────┐
                     │       CLIENTS        │
                     │ Web / Mobile/Postman │
                     └──────────┬───────────┘
                                |
                                v
                     ┌──────────────────────┐
                     │    REST API /v1      │
                     └──────────┬───────────┘
                                |
                                v
                     ┌──────────────────────┐
                     │     Controllers      │
                     └──────────┬───────────┘
                                |
                                v
                     ┌──────────────────────┐
                     │      Services       │
                     └──────────┬───────────┘
                                |
                 ┌──────────────┴──────────────┐
                 |                             |
                 v                             v
        ┌─────────────────┐          ┌──────────────────┐
        │ Internal Domain │          │ External Provider│
        │     Services    │          │     Services     │
        └────────┬────────┘          └─────────┬────────┘
                 |                            |
                 v                   ┌────────┼────────┐
             MySQL                  GitHub   Google   X
                                             |
                                        Open-Meteo
                                        JSONPlaceholder
```

------------------------------------------------------------------------

# 36. Data Exchange Mode

Explicitly document:

``` text
Protocol:
HTTP/HTTPS

Architectural style:
REST

Data format:
JSON

Communication model:
Request/response

Authentication:
Bearer tokens / Sanctum / OAuth 2.0 depending on service

Transport:
HTTP/HTTPS
```

Example:

``` http
GET /api/v1/events HTTP/1.1
Accept: application/json
Authorization: Bearer TOKEN
```

Response:

``` http
HTTP/1.1 200 OK
Content-Type: application/json
```

``` json
{
    "success": true,
    "data": []
}
```

------------------------------------------------------------------------

# 37. Error Handling Architecture

Create a consistent error strategy.

Internal errors should be converted into controlled API responses.

External API errors should be translated into meaningful responses.

Example:

``` text
External API
    |
    X
Failure
    |
    v
Provider Service
    |
    v
Application Exception
    |
    v
Exception Handler
    |
    v
JSON Error Response
```

Possible provider errors:

``` text
PROVIDER_NOT_CONFIGURED
PROVIDER_UNAUTHORIZED
PROVIDER_RATE_LIMITED
PROVIDER_UNAVAILABLE
PROVIDER_TIMEOUT
PROVIDER_INVALID_RESPONSE
```

------------------------------------------------------------------------

# 38. Logging

Use Laravel logging.

Log:

-   External provider failures.
-   Unexpected API responses.
-   Authentication failures where appropriate.
-   Important application errors.

Never log:

-   Passwords.
-   API keys.
-   OAuth secrets.
-   Bearer tokens.

------------------------------------------------------------------------

# 39. Caching

Where appropriate, use caching for external API responses that do not
need to be real-time.

Examples:

-   Weather data.
-   GitHub public repository results.

Do not over-engineer caching.

Document:

-   Why caching exists.
-   What is cached.
-   Cache duration.
-   How stale data is handled.

This supports the REST cacheability discussion.

------------------------------------------------------------------------

# 40. Resilience

External APIs are unreliable dependencies.

Implement reasonable:

-   Timeouts.
-   Error handling.
-   Optional-provider behavior.
-   Logging.
-   Response normalization.
-   Cache where appropriate.

The dashboard should use graceful degradation.

Example:

``` text
GitHub works
Weather works
X fails
Google not configured

Dashboard still returns useful data.
```

------------------------------------------------------------------------

# 41. API Documentation

Create a clear API reference.

For every endpoint document:

``` text
Method
URL
Authentication
Headers
Parameters
Request body
Success response
Error responses
Example request
Example response
```

------------------------------------------------------------------------

# 42. README Requirements

The README MUST contain:

## Project overview

What CampusConnect is.

## Features

List major features.

## Architecture

Explain Modular Monolith + MVCS.

## Requirements

PHP, Composer, MySQL, etc.

## Installation

Example:

``` bash
git clone <repository>
cd campus-connect
composer install
cp .env.example .env
php artisan key:generate
```

Configure MySQL.

Then:

``` bash
php artisan migrate --seed
php artisan serve
```

## Testing

Example:

``` bash
php artisan test
```

## API usage

Explain `/api/v1`.

## Environment variables

Explain provider configuration.

## Security

Explain that secrets must remain in `.env`.

------------------------------------------------------------------------

# 43. Suggested Project Structure

Target structure:

``` text
campus-connect/
│
├── app/
│   ├── Modules/
│   │   ├── Auth/
│   │   │   ├── Controllers/
│   │   │   ├── Requests/
│   │   │   ├── Services/
│   │   │   ├── Resources/
│   │   │   └── Routes/
│   │   │
│   │   ├── User/
│   │   ├── Event/
│   │   ├── Announcement/
│   │   ├── Integration/
│   │   │   ├── Controllers/
│   │   │   ├── Services/
│   │   │   │   ├── GitHubService.php
│   │   │   │   ├── GoogleCalendarService.php
│   │   │   │   ├── XService.php
│   │   │   │   ├── OpenMeteoService.php
│   │   │   │   └── JsonPlaceholderService.php
│   │   │   ├── Resources/
│   │   │   └── Routes/
│   │   │
│   │   └── Dashboard/
│   │
│   └── Infrastructure/
│       ├── Contracts/
│       ├── Exceptions/
│       ├── Http/
│       └── Logging/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── docs/
│   ├── 01-restful-web-services.md
│   ├── 02-conceptual-framework.md
│   ├── 03-api-comparative-analysis.md
│   ├── 04-api-integration-findings.md
│   ├── 05-api-development-tools.md
│   ├── 06-laravel-rest-implementation.md
│   ├── 07-proposed-architecture.md
│   ├── architecture.md
│   ├── api-reference.md
│   └── testing.md
│
├── routes/
│   └── api.php
│
├── tests/
│   ├── Feature/
│   └── Unit/
│
├── .env.example
├── README.md
├── composer.json
└── ...
```

------------------------------------------------------------------------

# 44. Route Organization

Use module route files if practical, loaded by the application route
configuration.

The final public URL must remain:

``` text
/api/v1/...
```

Do not expose internal module paths in URLs.

Example internal organization:

``` text
Auth/Routes/api.php
Event/Routes/api.php
Announcement/Routes/api.php
Integration/Routes/api.php
Dashboard/Routes/api.php
```

Then register them centrally.

------------------------------------------------------------------------

# 45. Dependency Injection

Use Laravel's dependency injection/container.

Example:

``` php
class EventController
{
    public function __construct(
        private EventService $eventService
    ) {}
}
```

For external providers:

``` php
class IntegrationController
{
    public function __construct(
        private GitHubService $githubService,
        private OpenMeteoService $weatherService
    ) {}
}
```

Avoid manually instantiating services with `new` inside controllers.

------------------------------------------------------------------------

# 46. DTOs

Use DTOs when external responses or internal service inputs become
complex.

For example:

``` text
WeatherData
GitHubRepositoryData
CalendarEventData
SocialPostData
```

DTOs should normalize provider-specific structures.

For example, GitHub may return a large response, but CampusConnect may
expose only:

``` json
{
    "name": "repository-name",
    "description": "Repository description",
    "url": "https://github.com/...",
    "stars": 100
}
```

Do not expose unnecessary provider-specific fields.

------------------------------------------------------------------------

# 47. External API Response Normalization

Each provider service should translate provider-specific data into
application-friendly structures.

Example:

``` text
GitHub response
       |
       v
GitHubService
       |
       v
Normalized data
       |
       v
GitHubResource / JSON
```

Do not make the frontend/client understand five different provider
response structures.

------------------------------------------------------------------------

# 48. Environment-Aware Behavior

The application MUST work in a clean local environment even if external
credentials are missing.

For optional integrations:

``` text
Missing credentials
       |
       v
Not configured response
       |
       v
Application continues
```

For example:

``` json
{
    "success": false,
    "message": "Google Calendar integration is not configured.",
    "error": {
        "code": "PROVIDER_NOT_CONFIGURED",
        "provider": "google_calendar"
    }
}
```

Do not crash with an unhandled exception.

------------------------------------------------------------------------

# 49. Academic Evidence

Create a `docs/academic-evidence.md` file containing a checklist.

Example:

``` text
TASK 1
[ ] REST definition
[ ] REST principles
[ ] Architecture
[ ] HTTP
[ ] JSON

TASK 2
[ ] Conceptual framework
[ ] Architecture diagram
[ ] Data flow

TASK 3
[ ] GitHub comparison
[ ] Google comparison
[ ] X comparison
[ ] Open-Meteo comparison
[ ] JSONPlaceholder comparison

TASK 4
[ ] GitHub interaction
[ ] Google interaction
[ ] X interaction
[ ] Weather interaction
[ ] JSONPlaceholder interaction

TASK 5
[ ] Laravel
[ ] MySQL
[ ] Sanctum
[ ] Postman
[ ] Git
[ ] Composer
[ ] HTTP Client
[ ] OpenAPI

TASK 6
[ ] Laravel REST API
[ ] MySQL
[ ] GET
[ ] POST
[ ] PATCH
[ ] DELETE
[ ] JSON
[ ] Authentication

TASK 7
[ ] Proposed architecture
[ ] Controllers
[ ] Operations
[ ] Service type
[ ] Data exchange mode
[ ] Architectural advantages
```

This checklist is mandatory.

------------------------------------------------------------------------

# 50. Academic Mapping

Create a final mapping table in documentation:

  Project Component                                  Academic Task
  -------------------------------------------------- ---------------
  REST documentation                                 Task 1
  Architecture diagram                               Task 2
  Five API integrations/comparison                   Task 3
  Postman/API findings                               Task 4
  Technology documentation                           Task 5
  Laravel + MySQL implementation                     Task 6
  Modular Monolith MVCS + API Gateway architecture   Task 7

------------------------------------------------------------------------

# 51. Implementation Order

Antigravity should implement in this order.

## Phase 1 --- Foundation

1.  Create Laravel application.
2.  Configure MySQL.
3.  Configure Git.
4.  Configure API versioning.
5.  Create module structure.
6.  Configure exception handling.
7.  Configure API response conventions.

## Phase 2 --- Authentication

1.  Install/configure Sanctum.
2.  User migration/model.
3.  Registration.
4.  Login.
5.  Logout.
6.  Current-user endpoint.
7.  Roles/policies.

## Phase 3 --- Internal Modules

1.  Event migration/model.
2.  Event service/controller/resource/requests.
3.  Event routes.
4.  Announcement migration/model.
5.  Announcement service/controller/resource/requests.
6.  Announcement routes.
7.  Seeders.

## Phase 4 --- External Integrations

Implement:

1.  GitHub.
2.  Open-Meteo.
3.  JSONPlaceholder.
4.  X.  
5.  Google Calendar.

Use mocked HTTP tests.

## Phase 5 --- Dashboard

Implement:

``` text
DashboardController
DashboardService
DashboardResource
```

Aggregate internal and external information.

## Phase 6 --- Security and Resilience

Add:

-   Authorization.
-   Rate limiting.
-   Timeouts.
-   Logging.
-   Error handling.
-   Provider failure handling.
-   Optional integration behavior.
-   Caching where useful.

## Phase 7 --- Testing

Implement automated tests.

## Phase 8 --- Documentation

Complete all seven academic documentation sections.

## Phase 9 --- Final Verification

Run:

``` bash
php artisan test
php artisan route:list
php artisan migrate:fresh --seed
```

Verify API endpoints.

------------------------------------------------------------------------

# 52. Definition of Done

The project is NOT complete until:

## Architecture

-   [ ] Modular Monolith implemented.
-   [ ] MVCS implemented.
-   [ ] Controllers are thin.
-   [ ] Services contain business/integration logic.
-   [ ] External APIs are isolated behind provider services.
-   [ ] Modules are logically separated.

## REST

-   [ ] Versioned `/api/v1`.
-   [ ] Resource-based routes.
-   [ ] Correct HTTP methods.
-   [ ] Correct HTTP status codes.
-   [ ] JSON responses.
-   [ ] Stateless API authentication.

## Database

-   [ ] MySQL configured.
-   [ ] Migrations exist.
-   [ ] Relationships work.
-   [ ] Seeders exist.

## Authentication

-   [ ] Sanctum configured.
-   [ ] Registration.
-   [ ] Login.
-   [ ] Logout.
-   [ ] Protected endpoints.
-   [ ] Authorization.

## Five APIs

-   [ ] GitHub integration.
-   [ ] Google Calendar integration.
-   [ ] X integration.
-   [ ] Open-Meteo integration.
-   [ ] JSONPlaceholder integration.

## Resilience

-   [ ] Missing provider credentials handled.
-   [ ] Provider timeout handled.
-   [ ] Provider error handled.
-   [ ] Dashboard supports partial failure.

## Testing

-   [ ] Authentication tests.
-   [ ] CRUD tests.
-   [ ] Authorization tests.
-   [ ] External integration tests with mocks.
-   [ ] Dashboard aggregation tests.

## Documentation

-   [ ] Task 1 documented.
-   [ ] Task 2 documented.
-   [ ] Task 3 documented.
-   [ ] Task 4 documented.
-   [ ] Task 5 documented.
-   [ ] Task 6 documented.
-   [ ] Task 7 documented.

------------------------------------------------------------------------

# 53. Important Implementation Restrictions

Antigravity MUST NOT:

1.  Convert this into a microservices architecture.
2.  Build a WordPress application.
3.  Build a traditional Blade website as the main deliverable.
4.  Put external API calls directly in controllers.
5.  Put database business logic directly in controllers.
6.  Hard-code secrets.
7.  Require Mapbox.
8.  Require Facebook/Instagram.
9.  Require X or Google credentials for the core application to boot.
10. Make live external APIs mandatory for automated tests.
11. Fake API responses and present them as real provider interactions.
12. Claim an API was successfully tested when it was not.
13. Invent screenshots.
14. Invent API credentials.
15. Commit `.env`.
16. Store provider secrets in MySQL.
17. Remove the five-provider comparative analysis.
18. Remove the documentation mapping to the seven academic tasks.

------------------------------------------------------------------------

# 54. Code Quality Rules

Prefer:

-   Single responsibility.
-   Dependency injection.
-   Small methods.
-   Explicit validation.
-   Typed PHP where practical.
-   Meaningful names.
-   Reusable services.
-   Clear exception types.
-   Consistent response structures.
-   Feature tests for API behavior.

Avoid:

-   God controllers.
-   Giant service classes.
-   Duplicated provider code.
-   Hard-coded URLs throughout the application.
-   Hard-coded credentials.
-   Unnecessary abstractions.
-   Premature optimization.

------------------------------------------------------------------------

# 55. Provider URLs and Configuration

External API base URLs should be centralized in configuration.

Do not scatter URLs like:

``` php
Http::get('https://...');
```

throughout the codebase.

Prefer configuration:

``` text
config/services.php
```

and provider-specific config entries.

Example conceptual configuration:

``` php
'github' => [
    'base_url' => env('GITHUB_BASE_URL'),
    'token' => env('GITHUB_TOKEN'),
],
```

Do the same for other providers.

------------------------------------------------------------------------

# 56. API Gateway Concept

CampusConnect should be described as an **API gateway/aggregation layer
at the application boundary**, while remaining a modular monolith
internally.

This distinction is important:

``` text
Architecture:
Modular Monolith

Client-facing role:
REST API Gateway/Aggregator

Internal organization:
MVCS + Services + Modules
```

Do not claim that CampusConnect is a distributed gateway microservice.

------------------------------------------------------------------------

# 57. Why Modular Monolith?

Document the advantages:

-   Easier deployment than microservices.
-   Easier local development.
-   Lower infrastructure complexity.
-   Clear module boundaries.
-   Easier debugging.
-   Strong separation of responsibilities.
-   Can evolve toward separate services later if justified.
-   Suitable for an academic project while still demonstrating
    professional architecture.

Discuss tradeoffs:

-   Modules still share one runtime.
-   Database may remain shared.
-   Independent scaling is limited.
-   A poorly designed module can still create coupling.
-   Requires discipline to maintain boundaries.

------------------------------------------------------------------------

# 58. Why MVCS?

Explain:

``` text
Model
= Data

View/Resource
= Representation

Controller
= HTTP entry point

Service
= Business/application logic
```

Advantages:

-   Thin controllers.
-   Testable business logic.
-   Easier maintenance.
-   Better separation of concerns.
-   Easier API integration.
-   Cleaner architecture.

------------------------------------------------------------------------

# 59. Final Expected Request Flow

For an internal resource:

``` text
Client
 |
 | GET /api/v1/events
 v
Router
 |
 v
EventController
 |
 v
EventService
 |
 v
Event Model
 |
 v
MySQL
 |
 v
EventResource
 |
 v
JSON
```

For an external provider:

``` text
Client
 |
 | GET /api/v1/integrations/github/repositories
 v
Router
 |
 v
IntegrationController
 |
 v
GitHubService
 |
 v
GitHub REST API
 |
 v
JSON
 |
 v
Normalize response
 |
 v
CampusConnect JSON
```

For aggregation:

``` text
Client
 |
 | GET /api/v1/dashboard
 v
DashboardController
 |
 v
DashboardService
 |
 +--> EventService --------> MySQL
 |
 +--> AnnouncementService -> MySQL
 |
 +--> GitHubService ------> GitHub
 |
 +--> OpenMeteoService ---> Open-Meteo
 |
 +--> XService -----------> X
 |
 +--> GoogleCalendar -----> Google
 |
 v
DashboardResource
 |
 v
Unified JSON response
```

------------------------------------------------------------------------

# 60. Final Academic Narrative

The final README and documentation should be able to explain the project
in approximately this form:

> CampusConnect is a Laravel-based RESTful web service designed as a
> modular monolith using the Model-View/Resource-Controller-Service
> architecture. The system exposes campus resources such as events and
> announcements through a versioned REST API while integrating external
> services including GitHub, Google Calendar, X, Open-Meteo, and
> JSONPlaceholder.
>
> The system demonstrates REST principles, HTTP communication, JSON data
> exchange, authentication, authorization, third-party API consumption,
> API aggregation, service-oriented internal communication, and MySQL
> persistence.
>
> The architecture separates HTTP concerns from application logic
> through controllers and services. External API integrations are
> isolated into dedicated provider services, allowing the system to
> normalize external data and present a consistent interface to clients.
>
> The dashboard endpoint demonstrates API aggregation by combining
> internal campus data with multiple external providers. This reduces
> the need for clients to integrate independently with multiple APIs and
> provides centralized authentication, error handling, validation, and
> provider abstraction.

------------------------------------------------------------------------

# 61. Final Instruction to Antigravity

Build this as a **real, runnable Laravel application**, not as
pseudocode or a conceptual scaffold.

Implement the architecture first, then functionality, then testing, then
documentation.

Whenever a design decision is necessary, prefer the option that:

1.  Preserves the Modular Monolith architecture.
2.  Preserves MVCS.
3.  Keeps controllers thin.
4.  Keeps external integrations inside services.
5.  Keeps modules loosely coupled.
6.  Keeps secrets secure.
7.  Keeps optional third-party integrations from breaking the core
    application.
8.  Makes the seven academic tasks demonstrable.
9.  Produces clean REST/JSON interfaces.
10. Is simple enough to explain during an academic presentation.

Do not over-engineer the project.

The final system must be understandable enough for a student to explain:

``` text
What REST is
        ↓
How HTTP/JSON work
        ↓
How APIs communicate
        ↓
How Laravel implements REST
        ↓
How MySQL stores application data
        ↓
How third-party APIs are integrated
        ↓
How services isolate business logic
        ↓
How Modular Monolith + MVCS organizes the application
        ↓
Why the proposed architecture improves client/API integration
```

The seven academic tasks are not separate from the software.

**The software itself must serve as the practical demonstration of all
seven tasks.**
