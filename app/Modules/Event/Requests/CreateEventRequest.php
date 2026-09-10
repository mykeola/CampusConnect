<?php

declare(strict_types=1);

namespace App\Modules\Event\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CreateEventRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Event title is required.',
            'starts_at.required' => 'Event start date and time are required.',
            'starts_at.date' => 'Event start date must be a valid date format.',
            'ends_at.required' => 'Event end date and time are required.',
            'ends_at.after' => 'Event end time must be after the start time.',
        ];
    }
}
