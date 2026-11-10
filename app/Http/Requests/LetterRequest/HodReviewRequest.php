<?php

declare(strict_types=1);

namespace App\Http\Requests\LetterRequest;

use App\Models\LetterRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

final class HodReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $letterRequest = $this->route('letterRequest');
        return $letterRequest && Gate::allows('hodReview', $letterRequest);
    }

    /**
     * Prepare inputs for validation (Sanitization).
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('comments')) {
            $this->merge([
                'comments' => trim(strip_tags((string) $this->input('comments'))),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, \Illuminate\Validation\Rules\Unique|string>>
     */
    public function rules(): array
    {
        return [
            'action'   => ['required', Rule::in(['approve', 'reject'])],
            'comments' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'action.required'   => 'An action (approve or reject) is required.',
            'action.in'         => 'Action must be either approve or reject.',
            'comments.max'      => 'Comments may not exceed 1000 characters.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $letterRequest = $this->route('letterRequest');

            if (!$letterRequest) {
                return;
            }

            // Ensure letter is in hod_review status
            if ($letterRequest->status !== 'hod_review') {
                $validator->errors()->add('status', 'This letter request is not pending HOD review.');
            }

            // Comments required when rejecting
            if ($this->input('action') === 'reject' && !$this->filled('comments')) {
                $validator->errors()->add('comments', 'Comments are required when rejecting a letter request.');
            }
        });
    }
}