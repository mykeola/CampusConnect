# CampusConnect Architecture Guide

## 1. System Topology

CampusConnect is structured as a **Modular Monolith** using **MVCS** patterns:

```text
app/
├── Infrastructure/
│   ├── Contracts/       # Interfaces for provider abstraction
│   ├── Exceptions/      # Domain and external service exceptions
│   └── Traits/          # Standardized ApiResponseTrait
└── Modules/
    ├── Auth/            # Sanctum token authentication & registration
    ├── User/            # User domain model, RBAC roles, policies
    ├── Event/           # Campus event lifecycle, pagination, filtering
    ├── Announcement/    # Campus news & notices lifecycle
    ├── Integration/     # External API services (GitHub, Weather, X, etc.)
    └── Dashboard/       # Signature aggregation service
```

## 2. Architectural Principles

1. **Strict Typing:** All PHP classes declare strict types (`declare(strict_types=1);`).
2. **Immutability & Finality:** Controllers, Services, and Models are declared `final`.
3. **Thin Controllers:** Controllers only receive HTTP inputs, execute Form Requests, and delegate to Services.
4. **Resilient Gateway:** External failures degrade gracefully without throwing 500 server errors.
5. **Security First:** All secrets remain in `.env` and are never committed to version control.
