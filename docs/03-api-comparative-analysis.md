# Task 3: Comparative Analysis of Five Web APIs

## 1. Overview

A critical objective of this project is to analyze and integrate heterogeneous web APIs operating across different domains, authentication mechanisms, data formats, and rate limiting constraints. 

This comparative analysis examines the five integrated APIs used in CampusConnect:
1. **GitHub REST API (v3)**
2. **Open-Meteo Weather API**
3. **JSONPlaceholder Testing API**
4. **X (Twitter) API (v2)**
5. **Google Calendar API (v3)**

Additionally, case studies of candidate APIs that were evaluated but excluded (Mapbox, Facebook Graph API, Dark Sky) are documented.

---

## 2. Comparative Matrix

| Feature | GitHub REST API | Open-Meteo API | JSONPlaceholder | X (Twitter) API | Google Calendar API |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Domain** | Source Code & Dev Resources | Atmospheric & Meteorological | Educational Mock Backend | Social Media & Microblogging | Productivity & Scheduling |
| **REST Architectural Style** | Level 3 (Hypermedia / HATEOAS) | Level 2 (HTTP Verbs & URIs) | Level 2 (Full CRUD Simulation) | Level 2 / Level 3 | Level 2 / Level 3 |
| **Supported HTTP Verbs** | GET, POST, PUT, PATCH, DELETE | GET only | GET, POST, PUT, PATCH, DELETE | GET, POST, DELETE | GET, POST, PUT, PATCH, DELETE |
| **Authentication Scheme** | Optional / Personal Access Token | None (Public / Keyless for non-commercial) | None (Open Public Mock) | OAuth 2.0 Bearer Token (App-Only or User) | OAuth 2.0 Authorization Code / Bearer |
| **Data Interchange** | JSON | JSON | JSON | JSON | JSON |
| **Typical Endpoints** | `/search/repositories`, `/users/{username}` | `/v1/forecast` | `/posts`, `/posts/{id}` | `/2/tweets/search/recent` | `/calendars/primary/events` |
| **Rate Limits** | 60 req/hr (unauth), 5,000 req/hr (auth) | 10,000 req/day (free tier) | Generous / Unmetered for testing | Strict (e.g., 100 posts/mo on free tier) | 1,000,000 queries/day |
| **Integration Complexity** | Moderate | Low | Very Low | High (Strict access gates) | High (OAuth consent & token refresh) |
| **Role in CampusConnect** | Campus developer resources & repos | Live campus weather conditions | Educational REST verb simulation | Social campus news and alerts | Campus scheduling & calendar events |

---

## 3. Deep-Dive Provider Analysis

### 3.1 GitHub REST API
* **Purpose:** Allows programmatic querying of repositories, commits, pull requests, and user identities.
* **Authentication:** Can be queried unauthenticated (limited to 60 requests/hour/IP) or authenticated using Personal Access Tokens via `Authorization: Bearer {token}`.
* **Strengths:** Outstanding documentation, rich hypermedia links, highly reliable infrastructure, predictable JSON structures.
* **Weaknesses:** Unauthenticated rate limits are quickly exhausted in shared network environments (such as university campuses or NAT networks).
* **CampusConnect Implementation:** Integrated via `GitHubService`. Results are normalized into `GitHubRepoData` and cached for 10 minutes to prevent rate limit starvation.

### 3.2 Open-Meteo API
* **Purpose:** Provides open meteorological forecasts, historical weather, and climate observations based on geographic coordinates.
* **Authentication:** Requires **no API key** for non-commercial educational usage, significantly reducing setup friction.
* **Strengths:** High uptime, precision latitude/longitude resolution, fast response times, zero credential requirement.
* **Weaknesses:** Weather codes follow raw WMO numerical definitions requiring client-side translation into human descriptions.
* **CampusConnect Implementation:** Integrated via `OpenMeteoService`. Translates numeric WMO codes (e.g. `0` -> "Clear sky", `61` -> "Rain") into readable text and caches readings for 30 minutes.

### 3.3 JSONPlaceholder
* **Purpose:** A mock online REST API designed specifically for developers to test HTTP interactions and frontend prototypes.
* **Authentication:** None required.
* **Strengths:** Supports full CRUD verbs (GET, POST, PUT, PATCH, DELETE); returns realistic mock data; mirrors real-world HTTP status codes (200, 201, 404).
* **Weaknesses:** Mutations are simulated in-memory for the single request cycle; subsequent GET requests do not show previously posted records.
* **CampusConnect Implementation:** Integrated via `JsonPlaceholderService` to demonstrate HTTP methods and verify API Gateway routing for create/update/delete actions.

### 3.4 X (Twitter) API (v2)
* **Purpose:** Real-time social broadcast and sentiment analysis.
* **Authentication:** OAuth 2.0 Bearer Token.
* **Strengths:** High-frequency real-time updates and public campus news broadcast.
* **Weaknesses:** Substantial developer gating, restrictive free tier limits, unpredictable policy changes.
* **CampusConnect Implementation:** Integrated via `XService`. Built with **graceful degradation**; if no token is configured in `.env`, the service returns an explicit `PROVIDER_NOT_CONFIGURED` status and allows the rest of the application to function unimpeded.

### 3.5 Google Calendar API (v3)
* **Purpose:** Retrieval and management of scheduling entries, timetable events, and calendar bookings.
* **Authentication:** OAuth 2.0 (Client ID, Client Secret, Redirect URI, and User Refresh Tokens).
* **Strengths:** Industry-standard scheduling infrastructure with rich metadata (start/end timestamps, geolocations, conferencing links).
* **Weaknesses:** Complex OAuth consent flow requiring HTTPS callbacks, local secret management, and user delegation.
* **CampusConnect Implementation:** Integrated via `GoogleCalendarService`. Includes environment detection and graceful fallback when credentials are unconfigured.

---

## 4. Evaluated and Excluded APIs: Academic Case Studies

### 4.1 Mapbox API
* **Reason for Exclusion:** Mapbox requires credit card authorization during account creation, even for free tiers. To keep the project reproducible for academic evaluation without commercial payment hurdles, Mapbox was excluded from core dependencies.

### 4.2 Facebook / Instagram Graph API
* **Reason for Exclusion:** Meta requires formal business verification, app review, and strict privacy audits before granting access to public feed search APIs. This introduces unpredictable administrative delays unsuitable for an academic project timeframe.

### 4.3 Dark Sky API (Deprecation Case Study)
* **Historical Significance:** Dark Sky was historically the benchmark developer weather API.
* **Deprecation Notice:** Apple acquired Dark Sky in 2020 and retired the API on March 31, 2023, migrating functionality into Apple WeatherKit (which requires paid Apple Developer accounts).
* **Academic Lesson:** Highlights the volatility of third-party API dependencies in distributed software architecture, demonstrating why adapter layers and provider abstraction interfaces (`WeatherProviderInterface`) are essential.
