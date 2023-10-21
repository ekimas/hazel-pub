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
            'due' => ['nullable', 'numeric'],
            'service_percentage' => ['nullable', 'numeric'],
            'atm' => ['nullable', 'numeric'],
            'grant_ko' => ['nullable', 'numeric'],
            'grant' => ['nullable', 'numeric'],
            'donation' => ['nullable', 'numeric'],
            'own_money' => ['nullable', 'numeric'],
            'carry_over' => ['nullable', 'numeric'],
            'equipment' => ['nullable', 'numeric'],
            'material' => ['nullable', 'numeric'],
            'maintenance' => ['nullable', 'numeric'],
            'service' => ['nullable', 'numeric'],
            'transport' => ['nullable', 'numeric'],
            'delegation' => ['nullable', 'numeric'],
            'accommodation' => ['nullable', 'numeric'],
            'salary' => ['nullable', 'numeric'],
            'online' => ['boolean'],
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
