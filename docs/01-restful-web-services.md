# Task 1: Fundamentals of RESTful Web Services

## 1. Introduction to REST

**REST** stands for **Representational State Transfer**, an architectural style for distributed hypermedia systems first formulated by Roy Thomas Fielding in his 2000 doctoral dissertation, *"Architectural Styles and the Design of Network-based Software Architectures"*. 

Rather than specifying a rigid protocol or transport standard, REST defines a set of architectural constraints that guide how distributed systems should communicate. When applied to web services running over HTTP, REST provides a stateless, scalable, resilient, and performant paradigm for client-server communication.

In **CampusConnect**, REST is utilized to expose campus resources (such as academic events and administrative announcements) and to integrate disparate third-party web services through standardized HTTP interactions and JSON data payloads.

---

## 2. Core Architectural Constraints of REST

To be considered truly RESTful, a software system must adhere to six foundational architectural constraints:

### 2.1 Client-Server Separation
* **Principle:** The user interface and client concerns are strictly separated from data storage and business logic concerns.
* **Benefit:** Independent evolution and scaling of client applications (web portals, mobile apps, CLI tools) and backend services without coupling.
* **CampusConnect Application:** The backend operates as a headless API Gateway in Laravel. Web or mobile clients interact exclusively through JSON endpoints (`/api/v1/...`).

### 2.2 Statelessness
* **Principle:** Every request from a client to the server must contain all of the context and credentials necessary to understand and process the request. The server must not store any client session state between requests.
* **Benefit:** Dramatically simplifies server architecture, enhances horizontal scalability, and eliminates session synchronization bottlenecks across web servers.
* **CampusConnect Application:** State is not stored in PHP sessions (`$_SESSION`). Authentication is validated on each individual request via cryptographically hashed Bearer tokens issued by Laravel Sanctum (`Authorization: Bearer {token}`).

### 2.3 Cacheability
* **Principle:** Responses must explicitly or implicitly define themselves as cacheable or non-cacheable to prevent clients from retrieving stale data or inappropriately reusing dynamic responses.
* **Benefit:** Reduces client-perceived latency, minimizes network bandwidth consumption, and alleviates load on server infrastructure.
* **CampusConnect Application:** External third-party calls (such as Open-Meteo weather forecasts and GitHub public repository searches) utilize server-side caching (10–30 minutes) to eliminate redundant external HTTP roundtrips.

### 2.4 Uniform Interface
* **Principle:** A single, consistent interface between clients and servers. This constraint is subdivided into four fundamental facets:
  1. **Identification of Resources:** Individual resources are identified in requests using uniform resource identifiers (URIs, e.g., `/api/v1/events/1`).
  2. **Manipulation of Resources Through Representations:** Clients manipulate resources via data representations (JSON) transmitted with appropriate HTTP verbs.
  3. **Self-Descriptive Messages:** Each message contains metadata (HTTP headers, MIME types like `application/json`, and standardized status codes) explaining how to process it.
  4. **Hypermedia as the Engine of Application State (HATEOAS):** Dynamic discovery of resource actions via hypermedia links.
* **CampusConnect Application:** Consistent URI structures, explicit HTTP verbs, and a standardized JSON envelope (`{ success, message, data, meta }`) are enforced across all modules.

### 2.5 Layered System
* **Principle:** The architecture is composed of hierarchical layers where an individual component cannot see beyond the immediate layer with which it is interacting.
* **Benefit:** Intermediaries such as load balancers, reverse proxies, API gateways, and firewalls can be deployed transparently.
* **CampusConnect Application:** CampusConnect acts as an API Gateway/Aggregation layer between client consumers and underlying data stores/external APIs (GitHub, X, Open-Meteo, Google).

### 2.6 Code-on-Demand (Optional)
* **Principle:** Servers may temporarily extend or customize client functionality by transferring executable code (e.g., JavaScript or applets).
* **CampusConnect Application:** As a pure RESTful JSON API Gateway, CampusConnect does not transfer client executables, keeping payloads lightweight and portable.

---

## 3. Resources and URIs in CampusConnect

In REST, a **resource** is an abstract piece of information, entity, or collection that can be named and addressed. Resources in CampusConnect use clean, noun-based, pluralized URIs:

| Resource URI | Description | Scope |
| :--- | :--- | :--- |
| `/api/v1/events` | Collection of campus events | Public read, Staff/Admin write |
| `/api/v1/events/{id}` | Specific event entity | Public read, Owner/Admin write |
| `/api/v1/announcements` | Collection of campus announcements | Public read, Staff/Admin write |
| `/api/v1/announcements/{id}` | Specific announcement entity | Public read, Owner/Admin write |
| `/api/v1/dashboard` | Aggregated campus & external data | Public read |
| `/api/v1/integrations/weather` | Campus weather information | Public read |
| `/api/v1/integrations/github/repositories` | GitHub repositories | Public read |

---

## 4. HTTP Verbs, Semantics, and Idempotency

REST leverages standard HTTP methods to express intent. Methods differ by **safety** (whether the method mutates server state) and **idempotency** (whether multiple identical requests produce the identical server state):

| HTTP Method | Operation | CRUD Equivalent | Safe? | Idempotent? | CampusConnect Usage |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **GET** | Retrieve resource | Read | **Yes** | **Yes** | List events, fetch weather, read profile |
| **POST** | Create new resource | Create | **No** | **No** | Register, login, create event/announcement |
| **PUT** | Replace entire resource | Update (Complete) | **No** | **Yes** | Full resource replacement |
| **PATCH** | Partial resource update | Update (Partial) | **No** | **No** | Modify specific event/announcement fields |
| **DELETE** | Remove resource | Delete | **No** | **Yes** | Delete event, delete announcement, logout |

---

## 5. HTTP Status Codes Matrix

CampusConnect communicates execution outcomes using precise RFC-compliant HTTP status codes:

```text
2xx Success
├── 200 OK: Request succeeded (GET, PATCH, DELETE confirmations).
├── 201 Created: New resource successfully created (POST).
└── 204 No Content: Request succeeded with no entity body returned.

4xx Client Errors
├── 400 Bad Request: Malformed request syntax or parameters.
├── 401 Unauthorized: Request lacks valid authentication credentials.
├── 403 Forbidden: Authenticated user lacks permission (RBAC Policy violation).
├── 404 Not Found: Target resource or endpoint does not exist.
├── 422 Unprocessable Entity: Form validation failed (e.g. invalid date or missing field).
└── 429 Too Many Requests: Rate limiting triggered.

5xx Server Errors
├── 500 Internal Server Error: Unexpected server-side failure.
├── 502 Bad Gateway: Upstream external API returned an invalid response.
└── 503 Service Unavailable: External service unconfigured or temporarily down.
```

---

## 6. Data Interchange with JSON

**JSON (JavaScript Object Notation)** is the industry standard format for RESTful data interchange:
1. **Lightweight & Text-Based:** Much lower overhead than XML or SOAP envelopes.
2. **Native Parsing:** Instantly deserialized by JavaScript, Python, PHP, Swift, and Kotlin.
3. **Structured:** Supports primitive types (strings, numbers, booleans, null) alongside nested objects and arrays.

### CampusConnect Standard Response Formats

#### Successful Single Resource Response:
```json
{
  "success": true,
  "message": "Event retrieved successfully.",
  "data": {
    "id": 1,
    "title": "Annual Campus Hackathon & Tech Expo 2026",
    "description": "A 48-hour collaborative engineering hackathon.",
    "location": "Main Engineering Complex, Hall B",
    "starts_at": "2026-09-12T09:00:00.000000Z",
    "ends_at": "2026-09-14T18:00:00.000000Z",
    "created_by": 2,
    "creator": {
      "id": 2,
      "name": "Dr. Jane Smith (Dean of Students)",
      "email": "staff@example.test",
      "role": "staff"
    }
  }
}
```

#### Standard Error Response:
```json
{
  "success": false,
  "message": "Validation failed.",
  "error": {
    "code": "VALIDATION_ERROR"
  },
  "errors": {
    "ends_at": [
      "Event end time must be after the start time."
    ]
  }
}
```

---

## 7. Authentication in RESTful Systems

Because REST is stateless, sessions cannot rely on browser cookies stored in server memory. CampusConnect supports the following authentication paradigms:

1. **Bearer Tokens (Token-Based Authentication):** The client includes a token in the `Authorization` header (`Authorization: Bearer {token}`). CampusConnect validates the cryptographically hashed personal access token via Laravel Sanctum.
2. **API Keys:** Used for external third-party access (e.g., GitHub Personal Access Tokens).
3. **OAuth 2.0:** Industry standard authorization framework used for delegated third-party access (e.g., Google Calendar).

---

## 8. REST Request Lifecycle in CampusConnect

```text
[ Client (Postman / Browser / Mobile) ]
                  │
                  ▼  HTTP Request (Headers, Method, JSON Body)
        [ Laravel HTTP Kernel ]
                  │
                  ▼  Routing & Middleware (CORS, Sanctum Bearer Token Auth)
            [ Router ]
                  │
                  ▼  Validated via Form Request (e.g. CreateEventRequest)
        [ Final Controller ] (Thin: HTTP-level input/response handling)
                  │
                  ▼  Method Call
         [ Domain Service ]  (Fat: Business logic, transactions, caching)
                  │
         ┌────────┴────────┐
         ▼                 ▼
   [ Eloquent ORM ]  [ External HTTP Provider ]
         │                 │
         ▼                 ▼
     [ MySQL ]      [ GitHub / Open-Meteo / X ]
         │                 │
         └────────┬────────┘
                  │
                  ▼  Normalized Data via DTOs
        [ Eloquent API Resource ] (Data masking, ISO timestamps)
                  │
                  ▼  Standardized JSON Envelope
[ Client Response: 200/201/422/503 + application/json ]
```
