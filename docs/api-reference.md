# CampusConnect API Reference (/api/v1)

All endpoints return responses in a standardized JSON envelope:
```json
{
  "success": true,
  "message": "Human-readable status message",
  "data": {},
  "meta": {}
}
```

---

## 1. Authentication Endpoints

### 1.1 Register New User
* **Method:** `POST`
* **URL:** `/api/v1/auth/register`
* **Auth:** None (Public)
* **Headers:** `Content-Type: application/json`, `Accept: application/json`
* **Request Body:**
  ```json
  {
    "name": "Jane Student",
    "email": "jane@campus.test",
    "password": "secretpassword",
    "password_confirmation": "secretpassword",
    "role": "student"
  }
  ```
* **Success Status:** `201 Created`

### 1.2 Login & Issue Bearer Token
* **Method:** `POST`
* **URL:** `/api/v1/auth/login`
* **Auth:** None (Public)
* **Request Body:**
  ```json
  {
    "email": "admin@example.test",
    "password": "password"
  }
  ```
* **Success Status:** `200 OK`
* **Response Sample:**
  ```json
  {
    "success": true,
    "message": "Login successful.",
    "data": {
      "user": { "id": 1, "name": "System Administrator", "role": "admin" },
      "token": "1|AbCdEf123456...",
      "token_type": "Bearer"
    }
  }
  ```

### 1.3 Get Authenticated Profile
* **Method:** `GET`
* **URL:** `/api/v1/auth/me`
* **Auth:** `Bearer {token}`
* **Success Status:** `200 OK`

### 1.4 Logout & Revoke Token
* **Method:** `POST`
* **URL:** `/api/v1/auth/logout`
* **Auth:** `Bearer {token}`
* **Success Status:** `200 OK`

---

## 2. Events Endpoints

### 2.1 List Events (Paginated)
* **Method:** `GET`
* **URL:** `/api/v1/events`
* **Query Parameters:**
  * `page` (integer, default: 1)
  * `per_page` (integer, default: 15, max: 100)
  * `location` (string, optional)
  * `starts_after` (ISO date, optional)
  * `starts_before` (ISO date, optional)
  * `search` (string, optional)
* **Success Status:** `200 OK`

### 2.2 Retrieve Single Event
* **Method:** `GET`
* **URL:** `/api/v1/events/{id}`
* **Success Status:** `200 OK`

### 2.3 Create Event
* **Method:** `POST`
* **URL:** `/api/v1/events`
* **Auth:** `Bearer {token}` (Role: `staff` or `admin`)
* **Request Body:**
  ```json
  {
    "title": "Robotics Exhibition 2026",
    "description": "Showcase of student autonomous robotics projects.",
    "location": "Science Quadrangle Hall 2",
    "starts_at": "2026-10-15T10:00:00Z",
    "ends_at": "2026-10-15T16:00:00Z"
  }
  ```
* **Success Status:** `201 Created`

### 2.4 Update Event
* **Method:** `PATCH`
* **URL:** `/api/v1/events/{id}`
* **Auth:** `Bearer {token}` (Creator or `admin`)
* **Success Status:** `200 OK`

### 2.5 Delete Event
* **Method:** `DELETE`
* **URL:** `/api/v1/events/{id}`
* **Auth:** `Bearer {token}` (Creator or `admin`)
* **Success Status:** `200 OK`

---

## 3. Announcements Endpoints

### 3.1 List Announcements (Paginated)
* **Method:** `GET`
* **URL:** `/api/v1/announcements`
* **Success Status:** `200 OK`

### 3.2 Retrieve Single Announcement
* **Method:** `GET`
* **URL:** `/api/v1/announcements/{id}`
* **Success Status:** `200 OK`

### 3.3 Create Announcement
* **Method:** `POST`
* **URL:** `/api/v1/announcements`
* **Auth:** `Bearer {token}` (Role: `staff` or `admin`)
* **Request Body:**
  ```json
  {
    "title": "Campus Power Maintenance",
    "content": "Scheduled maintenance this Saturday from 06:00 to 12:00."
  }
  ```
* **Success Status:** `201 Created`

### 3.4 Update Announcement
* **Method:** `PATCH`
* **URL:** `/api/v1/announcements/{id}`
* **Auth:** `Bearer {token}` (Creator or `admin`)
* **Success Status:** `200 OK`

### 3.5 Delete Announcement
* **Method:** `DELETE`
* **URL:** `/api/v1/announcements/{id}`
* **Auth:** `Bearer {token}` (Creator or `admin`)
* **Success Status:** `200 OK`

---

## 4. Aggregated Dashboard Endpoint

### 4.1 Get Aggregated Dashboard
* **Method:** `GET`
* **URL:** `/api/v1/dashboard`
* **Auth:** None (Public)
* **Query Parameters:**
  * `latitude` (float, optional)
  * `longitude` (float, optional)
* **Success Status:** `200 OK`
* **Response Payload:** Aggregates upcoming events, announcements, weather readings, GitHub developer resources, social updates, and provider health in `meta.providers`.

---

## 5. Third-Party Integrations Endpoints

### 5.1 Weather (Open-Meteo)
* **Method:** `GET`
* **URL:** `/api/v1/integrations/weather`
* **Query Parameters:** `latitude`, `longitude` (optional; defaults to configured campus coordinates)

### 5.2 GitHub Repositories
* **Method:** `GET`
* **URL:** `/api/v1/integrations/github/repositories`
* **Query Parameters:** `query` (default: `laravel`), `per_page` (default: 10)

### 5.3 GitHub User Profile
* **Method:** `GET`
* **URL:** `/api/v1/integrations/github/users/{username}`

### 5.4 X (Twitter) Recent Posts
* **Method:** `GET`
* **URL:** `/api/v1/integrations/x/posts`
* **Query Parameters:** `query`, `limit`

### 5.5 Google Calendar Events
* **Method:** `GET`
* **URL:** `/api/v1/integrations/google/calendar/events`
* **Headers:** `X-Google-Access-Token` or Bearer token

### 5.6 JSONPlaceholder Mock CRUD Endpoints
* **GET** `/api/v1/integrations/jsonplaceholder/posts` (List mock posts)
* **GET** `/api/v1/integrations/jsonplaceholder/posts/{id}` (Get single mock post)
* **POST** `/api/v1/integrations/jsonplaceholder/posts` (Create simulated post)
* **PATCH** `/api/v1/integrations/jsonplaceholder/posts/{id}` (Update simulated post)
* **DELETE** `/api/v1/integrations/jsonplaceholder/posts/{id}` (Delete simulated post)
