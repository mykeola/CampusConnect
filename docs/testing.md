# CampusConnect Automated Testing Documentation

## 1. Testing Strategy

CampusConnect adheres to comprehensive automated testing to verify architectural compliance, security boundaries, and operational resilience.

### Test Isolation Principles:
1. **Zero External Network Dependencies:** All third-party HTTP interactions (GitHub, Open-Meteo, X, Google Calendar, JSONPlaceholder) are mocked using `Http::fake()`. Tests execute deterministically and do not fail if third-party web services experience outages or if rate limits are exhausted.
2. **In-Memory SQLite Database:** Tests run against an isolated in-memory SQLite database (`:memory:`), providing lightning-fast migrations and execution without altering development MySQL data.
3. **Array Cache Store:** Server cache is swapped to `array` storage during test execution to prevent cross-test cache pollution.

---

## 2. Test Suites Summary

| Test Suite | File | Tests | Coverage |
| :--- | :--- | :---: | :--- |
| **Authentication** | `tests/Feature/AuthTest.php` | 7 | Registration, duplicate validation, login, invalid credentials, profile, 401 unauthenticated, logout revocation |
| **Events** | `tests/Feature/EventTest.php` | 7 | Public listing, single view, student forbidden (403), staff creation (201), date validation (422), creator ownership, admin override |
| **Announcements** | `tests/Feature/AnnouncementTest.php` | 4 | Public listing, student forbidden (403), staff creation (201), admin deletion (200) |
| **Integrations** | `tests/Feature/IntegrationTest.php` | 6 | Mocked GitHub repos (200) & rate-limit (429), Open-Meteo weather (200), JSONPlaceholder CRUD verbs, X unconfigured fallback, Google Calendar unconfigured fallback |
| **Dashboard** | `tests/Feature/DashboardTest.php` | 2 | Multi-source aggregation & graceful degradation under external API failure |
| **Application & Unit** | `tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.php` | 2 | Root JSON gateway endpoint & unit sanity check |
| **TOTAL** | | **28** | **100% Passing (111 Assertions)** |

---

## 3. How to Run the Automated Test Suite

Run the full suite using Artisan:
```bash
php artisan test
```

Run a specific test suite:
```bash
php artisan test tests/Feature/DashboardTest.php
```

Sample output:
```text
   PASS  Tests\Feature\AnnouncementTest
   PASS  Tests\Feature\AuthTest
   PASS  Tests\Feature\DashboardTest
   PASS  Tests\Feature\EventTest
   PASS  Tests\Feature\IntegrationTest

  Tests:    28 passed (111 assertions)
  Duration: 3.91s
```
