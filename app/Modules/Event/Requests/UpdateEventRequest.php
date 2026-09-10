<?php

declare(strict_types=1);

namespace App\Modules\Event\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['sometimes', 'required', 'date'],
            'ends_at' => ['sometimes', 'required', 'date'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $eventParam = $this->route('event');
            $event = $eventParam instanceof \App\Modules\Event\Models\Event 
                ? $eventParam 
                : \App\Modules\Event\Models\Event::find($eventParam);

            $startsAt = $this->input('starts_at') ?? $event?->starts_at;
            $endsAt = $this->input('ends_at');

            if ($startsAt && $endsAt && strtotime((string)$endsAt) <= strtotime((string)$startsAt)) {
                $validator->errors()->add('ends_at', 'Event end time must be after the start time.');
            }
        });
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Event title cannot be empty.',
            'starts_at.date' => 'Event start date must be a valid date format.',
            'ends_at.date' => 'Event end date must be a valid date format.',
        ];
    }
}
