<?php

declare(strict_types=1);

namespace App\Http\Requests\LetterRequest;

use App\Models\LetterRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

final class CodSignRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $letterRequest = $this->route('letterRequest');
        return $letterRequest && Gate::allows('codSign', $letterRequest);
    }

    /**
     * Prepare inputs for validation (Sanitization).
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('signature_path')) {
            $this->merge([
                'signature_path' => trim((string) $this->input('signature_path')),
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
            'signature_path' => ['nullable', 'string', 'max:500'],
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
            'signature_path.max' => 'Signature path may not exceed 500 characters.',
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

            // Ensure letter is in cod_review status
            if ($letterRequest->status !== 'cod_review') {
                $validator->errors()->add('status', 'This letter request is not pending CoD signature.');
            }
        });
    }
}