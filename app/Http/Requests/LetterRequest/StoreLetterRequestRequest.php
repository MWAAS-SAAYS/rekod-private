<?php

declare(strict_types=1);

namespace App\Http\Requests\LetterRequest;

use App\Models\LetterTemplate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

final class StoreLetterRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('draft', LetterRequest::class);
    }

    /**
     * Prepare inputs for validation (Sanitization).
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('template_data')) {
            $this->merge([
                'template_data' => array_map(
                    static fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value,
                    (array) $this->input('template_data')
                ),
            ]);
        }

        if ($this->filled('company_id')) {
            $this->merge([
                'company_id' => (int) $this->input('company_id'),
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
            'template_id'   => ['required', 'integer', 'exists:letter_templates,id'],
            'company_id'    => ['nullable', 'integer', 'exists:companies,id'],
            'template_data' => ['required', 'array', 'min:1'],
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
            'template_id.required'   => 'A letter template must be selected.',
            'template_id.exists'     => 'The selected template does not exist or is not active.',
            'company_id.exists'      => 'The selected company does not exist.',
            'template_data.required' => 'Template data is required to generate the letter.',
            'template_data.array'    => 'Template data must be an object.',
            'template_data.min'      => 'At least one template variable must be provided.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $template = LetterTemplate::query()
                ->active()
                ->find($this->integer('template_id'));

            if (!$template) {
                $validator->errors()->add('template_id', 'The selected template is not active.');

                return;
            }

            // Validate template_data against variables_schema
            $schema = $template->variables_schema ?? [];
            $requiredFields = array_keys(array_filter($schema, static fn ($field) => $field['required'] ?? false));

            foreach ($requiredFields as $field) {
                if (!isset($this->input('template_data')[$field]) || $this->input("template_data.{$field}") === '') {
                    $validator->errors()->add("template_data.{$field}", "The {$field} field is required by the template.");
                }
            }

            // Check for extra fields not in schema (optional: warn but allow)
            $providedFields = array_keys($this->input('template_data', []));
            $schemaFields = array_keys($schema);
            $extraFields = array_diff($providedFields, $schemaFields);

            foreach ($extraFields as $extra) {
                // Allow extra fields but they won't be used in template rendering
            }
        });
    }
}