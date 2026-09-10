# Task 6: Laravel and MySQL REST Implementation Walkthrough

## 1. Architectural Implementation Overview

CampusConnect implements a **Model-View/Resource-Controller-Service (MVCS)** architecture within a **Modular Monolith**. Every feature domain is encapsulated inside `app/Modules/{Module}`, strictly isolating responsibilities:

1. **Routes (`app/Modules/{Module}/Routes/api.php`):** Define URI endpoints and assign HTTP verbs.
2. **Form Requests (`app/Modules/{Module}/Requests/`):** Validate and sanitize all incoming client data before controllers receive execution.
3. **Controllers (`app/Modules/{Module}/Controllers/`):** Final, read-only classes that coordinate HTTP actions, verify authorization policies, and return API Resources.
4. **Services (`app/Modules/{Module}/Services/`):** Final classes containing all business logic, database transactions (`DB::transaction`), caching, and external API calls.
5. **Models (`app/Modules/{Module}/Models/`):** Final classes interacting with MySQL via Eloquent ORM.
6. **Resources (`app/Modules/{Module}/Resources/`):** Transform Eloquent models into safe, versioned public JSON representations.

---

## 2. End-to-End Implementation Walkthrough: Events Module

### 2.1 Route Registration (`app/Modules/Event/Routes/api.php`)
```php
Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index']);
    Route::get('/{event}', [EventController::class, 'show'])->whereNumber('event');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [EventController::class, 'store']);
        Route::patch('/{event}', [EventController::class, 'update'])->whereNumber('event');
        Route::delete('/{event}', [EventController::class, 'destroy'])->whereNumber('event');
    });
});
```

### 2.2 Form Request Validation (`app/Modules/Event/Requests/CreateEventRequest.php`)
```php
final class CreateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ];
    }
}
```

### 2.3 Thin Controller (`app/Modules/Event/Controllers/EventController.php`)
```php
final readonly class EventController
{
    use ApiResponseTrait;

    public function __construct(
        private EventService $eventService
    ) {}

    public function store(CreateEventRequest $request): JsonResponse
    {
        Gate::authorize('create', Event::class);

        $event = $this->eventService->create($request->validated(), $request->user());

        return $this->successResponse(
            data: new EventResource($event),
            message: 'Event created successfully.',
            statusCode: Response::HTTP_CREATED
        );
    }
}
```

### 2.4 Fat Service (`app/Modules/Event/Services/EventService.php`)
```php
final readonly class EventService
{
    public function create(array $data, User $creator): Event
    {
        return DB::transaction(function () use ($data, $creator): Event {
            $data['created_by'] = $creator->id;
            $event = Event::create($data);
            $event->load('creator');
            return $event;
        });
    }
}
```

### 2.5 Eloquent Model (`app/Modules/Event/Models/Event.php`)
```php
final class Event extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'title',
        'description',
        'location',
        'starts_at',
        'ends_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
```

### 2.6 Eloquent API Resource (`app/Modules/Event/Resources/EventResource.php`)
```php
final class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'starts_at' => $this->starts_at?->toISOString(),
            'ends_at' => $this->ends_at?->toISOString(),
            'created_by' => $this->created_by,
            'creator' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
```

---

## 3. External API Consumption Walkthrough

External services are encapsulated strictly behind dedicated service classes implementing common contracts. Controllers never execute raw HTTP requests directly.

### External Call Example: Open-Meteo Weather Service
```php
final readonly class OpenMeteoService implements WeatherProviderInterface
{
    public function getCurrentWeather(float $latitude, float $longitude): WeatherData
    {
        $cacheKey = "weather_{$latitude}_{$longitude}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($latitude, $longitude): WeatherData {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->timeout)
                ->acceptJson()
                ->get('/forecast', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                ]);

            if (!$response->successful()) {
                throw new ExternalServiceException('Weather service unavailable.', 'PROVIDER_UNAVAILABLE', 'open_meteo');
            }

            $current = $response->json('current');

            return new WeatherData(
                temperature: (float)$current['temperature_2m'],
                unit: '°C',
                condition: $this->mapWeatherCode((int)$current['weather_code']),
                windSpeed: (float)$current['wind_speed_10m'],
                relativeHumidity: (int)$current['relative_humidity_2m'],
                latitude: $latitude,
                longitude: $longitude,
                recordedAt: (string)$current['time']
            );
        });
    }
}
```

---

## 4. Key Architectural Rules Enforced in Code

1. **Thin Controllers:** Controllers only handle HTTP concerns; zero business logic.
2. **Strict Typing:** Every PHP file starts with `declare(strict_types=1);`.
3. **Immutability & Finality:** All classes are declared `final` to eliminate unintended inheritance.
4. **Eager Loading:** All collection queries use `Event::with('creator')` to prevent N+1 queries.
5. **Transactions:** Multi-step database mutations run inside `DB::transaction()`.
6. **Graceful Degradation:** External service failures throw standardized `ExternalServiceException` which are rendered as structured JSON errors rather than application crashes.
