<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class InvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'description' => ['required'],
            'number' => ['required'],
            'due' => ['sometimes', 'nullable', 'numeric'],
            'service_percentage' => ['sometimes', 'nullable', 'numeric'],
            'atm' => ['sometimes', 'nullable', 'numeric'],
            'grant_ko' => ['sometimes', 'nullable', 'numeric'],
            'grant' => ['sometimes', 'nullable', 'numeric'],
            'donation' => ['sometimes', 'nullable', 'numeric'],
            'own_money' => ['sometimes', 'nullable', 'numeric'],
            'carry_over' => ['sometimes', 'nullable', 'numeric'],
            'equipment' => ['sometimes', 'nullable', 'numeric'],
            'material' => ['sometimes', 'nullable', 'numeric'],
            'maintenance' => ['sometimes', 'nullable', 'numeric'],
            'service' => ['sometimes', 'nullable', 'numeric'],
            'transport' => ['sometimes', 'nullable', 'numeric'],
            'delegation' => ['sometimes', 'nullable', 'numeric'],
            'accommodation' => ['sometimes', 'nullable', 'numeric'],
            'salary' => ['sometimes', 'nullable', 'numeric'],
            'online' => ['boolean'],
            'income' => ['boolean'],
        ];
    }

    /**
     * Modify the input data before it's validated and processed.
     *
     * @return void
     */
    public function prepareForValidation(): void
    {
        $formsValues = $this->all();

        if (isset($formsValues['update'])) {
            foreach ($formsValues['changedFields'] as $key => $value) {
                $formsValues['invoice'][$key] = $value;
            }

            $formsValues['invoice']['online'] = $formsValues['invoice']['online'] === 1;

            $this->replace($formsValues['invoice']);
        } else {
            foreach ($formsValues as $key => $value) {
                if ($value === null) {
                    $formsValues[$key] = 0.0;
                }

                if ($key === 'online') {
                    $formsValues[$key] = $value === 'true';
                }
            }

            $this->replace($formsValues);
        }
    }
}
