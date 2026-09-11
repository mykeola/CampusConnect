# Task 4: Empirical Findings from API Interactions

## 1. Introduction

This document records empirical observations and technical findings obtained during the development, testing, and integration of the five external API providers within CampusConnect. Each provider is documented with exact request-response pairs, HTTP status codes, payload structures, observed behavior, advantages, and limitations.

---

## 2. Findings by Provider

### 2.1 Provider 1: GitHub REST API

* **Endpoint:** `GET https://api.github.com/search/repositories?q=laravel&sort=stars&order=desc&per_page=1`
* **Laravel Service:** `App\Modules\Integration\Services\GitHubService`
* **CampusConnect Gateway Route:** `GET /api/v1/integrations/github/repositories`
* **HTTP Method:** `GET`
* **Authentication:** Personal Access Token via header: `Authorization: Bearer {GITHUB_TOKEN}`
* **HTTP Status Code:** `200 OK`

#### Raw Upstream Response (Truncated Sample):
```json
{
  "total_count": 224500,
  "incomplete_results": false,
  "items": [
    {
      "id": 1863229,
      "node_id": "MDEwOlJlcG9zaXRvcnkxODYzMjI5",
      "name": "laravel",
      "full_name": "laravel/laravel",
      "private": false,
      "html_url": "https://github.com/laravel/laravel",
      "description": "Laravel is a web application framework with expressive, elegant syntax.",
      "stargazers_count": 78200,
      "forks_count": 24500,
      "language": "PHP"
    }
  ]
}
```

#### Normalized CampusConnect Output:
```json
{
  "success": true,
  "message": "GitHub repositories retrieved successfully.",
  "data": [
    {
      "id": 1863229,
      "name": "laravel",
      "full_name": "laravel/laravel",
      "description": "Laravel is a web application framework with expressive, elegant syntax.",
      "html_url": "https://github.com/laravel/laravel",
      "stars": 78200,
      "forks": 24500,
      "language": "PHP"
    }
  ],
  "meta": {
    "provider": "github",
    "query": "laravel",
    "count": 1
  }
}
```

* **Observed Behavior:** Extremely low latency (~180ms). When unauthenticated requests exceed 60 per hour, GitHub responds with `403 Forbidden` and `x-ratelimit-remaining: 0`.
* **Advantages:** High reliability, rich search filtering, standardized JSON schemas.
* **Limitations:** Requires Personal Access Tokens to avoid quick rate limit exhaustion in shared environments.

---

### 2.2 Provider 2: Open-Meteo Weather API

* **Endpoint:** `GET https://api.open-meteo.com/v1/forecast?latitude=6.5244&longitude=3.3792&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m`
* **Laravel Service:** `App\Modules\Integration\Services\OpenMeteoService`
* **CampusConnect Gateway Route:** `GET /api/v1/integrations/weather`
* **HTTP Method:** `GET`
* **Authentication:** None (Public / Keyless)
* **HTTP Status Code:** `200 OK`

#### Raw Upstream Response:
```json
{
  "latitude": 6.52,
  "longitude": 3.38,
  "utc_offset_seconds": 0,
  "current_units": {
    "temperature_2m": "°C",
    "relative_humidity_2m": "%",
    "weather_code": "wmo code",
    "wind_speed_10m": "km/h"
  },
  "current": {
    "time": "2026-09-10T08:45",
    "interval": 900,
    "temperature_2m": 27.8,
    "relative_humidity_2m": 82,
    "weather_code": 2,
    "wind_speed_10m": 11.2
  }
}
```

#### Normalized CampusConnect Output:
```json
{
  "success": true,
  "message": "Weather information retrieved successfully.",
  "data": {
    "temperature": 27.8,
    "unit": "°C",
    "condition": "Partly cloudy",
    "wind_speed": 11.2,
    "relative_humidity": 82,
    "latitude": 6.5244,
    "longitude": 3.3792,
    "recorded_at": "2026-09-10T08:45"
  },
  "meta": {
    "provider": "open_meteo",
    "source": "https://open-meteo.com"
  }
}
```

* **Observed Behavior:** Very rapid response (<120ms). Translating WMO code `2` to `"Partly cloudy"` provides human-readable context directly to consumers.
* **Advantages:** Zero credential requirement; no quota exhaustion during academic testing.
* **Limitations:** Only supports GET operations; does not support write or push operations.

---

### 2.3 Provider 3: JSONPlaceholder

* **Endpoint:** `POST https://jsonplaceholder.typicode.com/posts`
* **Laravel Service:** `App\Modules\Integration\Services\JsonPlaceholderService`
* **CampusConnect Gateway Route:** `POST /api/v1/integrations/jsonplaceholder/posts`
* **HTTP Method:** `POST`
* **Authentication:** None
* **HTTP Status Code:** `201 Created`

#### Request Payload:
```json
{
  "title": "Educational Networking Post",
  "body": "Testing HTTP POST method routing through Laravel Gateway.",
  "userId": 1
}
```

#### CampusConnect Response:
```json
{
  "success": true,
  "message": "JSONPlaceholder mock post created.",
  "data": {
    "id": 101,
    "title": "Educational Networking Post",
    "body": "Testing HTTP POST method routing through Laravel Gateway.",
    "userId": 1,
    "_simulated": true,
    "_note": "JSONPlaceholder simulates mutations without persisting records."
  },
  "meta": {
    "provider": "jsonplaceholder"
  }
}
```

* **Observed Behavior:** Correctly echoes input data and returns RFC-standard HTTP 201 Created with an auto-incremented ID (101).
* **Advantages:** Excellent educational tool to demonstrate POST, PATCH, and DELETE operations.
* **Limitations:** Data is not permanently written to upstream disk.

---

### 2.4 Provider 4: X (Twitter) API (v2)

* **Endpoint:** `GET https://api.twitter.com/2/tweets/search/recent?query=campus&max_results=10`
* **Laravel Service:** `App\Modules\Integration\Services\XService`
* **CampusConnect Gateway Route:** `GET /api/v1/integrations/x/posts`
* **HTTP Method:** `GET`
* **Authentication:** Bearer Token via `Authorization: Bearer {X_BEARER_TOKEN}`
* **Observed Behavior (Unconfigured Scenario):**
  When running in a fresh academic environment where the developer has not supplied an active Twitter Developer Bearer token, CampusConnect gracefully catches the condition:
  * **HTTP Status Code:** `503 Service Unavailable`
  * **Response:**
    ```json
    {
      "success": false,
      "message": "X (Twitter) integration is not configured. Please provide X_BEARER_TOKEN in environment settings.",
      "error": {
        "code": "PROVIDER_NOT_CONFIGURED",
        "provider": "x"
      }
    }
    ```
* **Advantages:** Highly relevant real-time social context when authenticated.
* **Limitations:** Strict access barriers, restricted developer tiers, and paid subscriptions for higher tier access.

---

### 2.5 Provider 5: Google Calendar API (v3)

* **Endpoint:** `GET https://www.googleapis.com/calendar/v3/calendars/primary/events`
* **Laravel Service:** `App\Modules\Integration\Services\GoogleCalendarService`
* **CampusConnect Gateway Route:** `GET /api/v1/integrations/google/calendar/events`
* **HTTP Method:** `GET`
* **Authentication:** OAuth 2.0 User Access Token via `Authorization: Bearer {token}`
* **Observed Behavior (Unconfigured Scenario):**
  * **HTTP Status Code:** `503 Service Unavailable`
  * **Response:**
    ```json
    {
      "success": false,
      "message": "Google Calendar integration is not configured. Please supply GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in environment settings.",
      "error": {
        "code": "PROVIDER_NOT_CONFIGURED",
        "provider": "google_calendar"
      }
    }
    ```
* **Advantages:** Industry-standard enterprise scheduling integration.
* **Limitations:** Requires complete OAuth 2.0 flow with public redirect URLs.

---

## 3. Empirical Test Execution Evidence

To substantiate the live operational status of the CampusConnect API Gateway, empirical testing was executed via Thunder Client and HTTP client tooling against the running service. The following test artifacts provide visual verification of the implementation:

### 3.1 Authentication & Token Issuance
* **Test:** `POST /api/v1/auth/login`
* **Evidence:** [`admin-login.png`](file:///c:/xampp/htdocs/campus%20connect/admin-login.png)
* **Outcome:** Demonstrates successful submission of administrator credentials, validation passing, and Sanctum plain-text token generation (`200 OK`).

### 3.2 Authenticated Profile Retrieval
* **Test:** `GET /api/v1/auth/profile`
* **Evidence:** [`admin-profile-detail.png`](file:///c:/xampp/htdocs/campus%20connect/admin-profile-detail.png)
* **Outcome:** Validates stateless token authentication via `Authorization: Bearer {token}` header, correctly resolving the admin user record and associated role permissions.

### 3.3 Event Resource Creation (Internal CRUD)
* **Test:** `POST /api/v1/events`
* **Evidence:** [`create-new-event.png`](file:///c:/xampp/htdocs/campus%20connect/create-new-event.png)
* **Outcome:** Verifies authorized event scheduling with title, description, location, and ISO-8601 timestamp validation, returning HTTP `201 Created`.

### 3.4 Campus Announcements Dispatch
* **Test:** `GET /api/v1/announcements` / `POST /api/v1/announcements`
* **Evidence:** [`announcement.PNG`](file:///c:/xampp/htdocs/campus%20connect/announcement.PNG)
* **Outcome:** Demonstrates campus-wide broadcast listing and publication with active status filtering.

### 3.5 Third-Party Weather Provider Integration (Open-Meteo)
* **Test:** `GET /api/v1/integrations/weather/current?latitude=6.5244&longitude=3.3792`
* **Evidence:** [`Weather-info-openmateo.png`](file:///c:/xampp/htdocs/campus%20connect/Weather-info-openmateo.png)
* **Outcome:** Demonstrates live upstream HTTP dispatch to Open-Meteo, JSON parsing, numeric WMO weather-code translation to human-readable condition ("Partly cloudy"), and delivery within the standardized CampusConnect envelope (`200 OK`).

