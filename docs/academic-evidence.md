# Academic Evidence and Task Completion Checklist

This document provides formal evidence of compliance with the seven academic tasks specified in the course brief.

---

## 1. Academic Task Mapping

| Project Component | Artifact / File Location | Academic Task | Status |
| :--- | :--- | :---: | :---: |
| **REST Fundamentals & Principles** | `docs/01-restful-web-services.md` | Task 1 | **COMPLETED** |
| **Conceptual Framework & Flow** | `docs/02-conceptual-framework.md` | Task 2 | **COMPLETED** |
| **Five API Comparative Analysis** | `docs/03-api-comparative-analysis.md` | Task 3 | **COMPLETED** |
| **Empirical API Interaction Findings** | `docs/04-api-integration-findings.md` | Task 4 | **COMPLETED** |
| **Development Tools & Technologies** | `docs/05-api-development-tools.md` | Task 5 | **COMPLETED** |
| **Laravel + MySQL REST Implementation** | `docs/06-laravel-rest-implementation.md`, Codebase (`app/Modules`) | Task 6 | **COMPLETED** |
| **Improved Gateway Architecture** | `docs/07-proposed-architecture.md` | Task 7 | **COMPLETED** |

---

## 2. Seven-Task Detailed Checklist

### TASK 1: RESTful Web Services
- [x] REST definition (Roy Fielding, distributed systems architectural style)
- [x] Six REST architectural constraints (Client-Server, Statelessness, Cacheability, Uniform Interface, Layered System, Code-on-Demand)
- [x] REST resource identification and naming conventions
- [x] Standard HTTP methods matrix (GET, POST, PUT, PATCH, DELETE) with safety and idempotency
- [x] RFC HTTP status codes categorized (2xx, 4xx, 5xx)
- [x] JSON data interchange advantages and structures
- [x] Authentication mechanisms (Sanctum Bearer tokens, OAuth 2.0, API keys)
- [x] Complete REST request lifecycle diagram connecting client to response

### TASK 2: Conceptual Framework
- [x] Conceptual framework diagram linking clients, gateway, services, database, and external APIs
- [x] Data flow and request flow documentation
- [x] Stateless authentication architecture
- [x] Decoupled service layer design
- [x] MySQL relational database design
- [x] Third-party API integration architecture
- [x] Standardized JSON data exchange format

### TASK 3: Comparative Analysis of Five APIs
- [x] GitHub REST API analysis
- [x] Open-Meteo Weather API analysis
- [x] JSONPlaceholder Testing API analysis
- [x] X (Twitter) API analysis
- [x] Google Calendar API analysis
- [x] Detailed comparative matrix covering 13 technical dimensions
- [x] Case study on Mapbox exclusion (payment card constraint)
- [x] Case study on Facebook/Instagram exclusion (administrative gating)
- [x] Case study on Dark Sky API retirement and deprecation

### TASK 4: Document Findings From API Interaction
- [x] GitHub repository retrieval request/response, HTTP status, and normalized output
- [x] Open-Meteo weather request/response, WMO code translation, and coordinates
- [x] JSONPlaceholder CRUD operations (POST, PATCH, DELETE) with simulated notice
- [x] X API authentication and unconfigured graceful fallback findings
- [x] Google Calendar OAuth and unconfigured graceful fallback findings

### TASK 5: Tools and Technologies
- [x] Laravel 11 framework evaluation
- [x] MySQL / MariaDB relational database evaluation
- [x] Laravel Sanctum token security evaluation
- [x] Laravel HTTP Client evaluation
- [x] Postman API collection and testing evaluation
- [x] Git and GitHub version control evaluation
- [x] Composer dependency management evaluation
- [x] OpenAPI / Swagger specification evaluation

### TASK 6: Laravel + MySQL REST Implementation
- [x] Functional Laravel REST API running on MySQL
- [x] HTTP GET, POST, PATCH, DELETE operations demonstrated on Events and Announcements
- [x] Thin controllers, fat services, and Eloquent API Resources implemented
- [x] Form Request validation with explicit error feedback implemented
- [x] RBAC policies (`student`, `staff`, `admin`) enforced server-side
- [x] External API consumption implemented inside dedicated provider services

### TASK 7: Improved RESTful Architecture
- [x] In-depth justification of API Gateway vs direct client-to-provider integration
- [x] Architectural flow diagram for API Gateway
- [x] Centralized authentication, validation, caching, and rate limiting benefits documented
- [x] Data exchange protocol standards formally documented
- [x] Justification for Modular Monolith + MVCS pattern documented
