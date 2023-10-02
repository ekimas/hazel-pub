<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class InvoicePostRequest extends FormRequest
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
            'due' => ['nullable', 'integer'],
            'service_percentage' => ['nullable', 'integer'],
            'atm' => ['nullable', 'integer'],
            'grant_ko' => ['nullable', 'integer'],
            'grant' => ['nullable', 'integer'],
            'donation' => ['nullable', 'integer'],
            'own_money' => ['nullable', 'integer'],
            'carry_over' => ['nullable', 'integer'],
            'equipment' => ['nullable', 'integer'],
            'material' => ['nullable', 'integer'],
            'maintenance' => ['nullable', 'integer'],
            'service' => ['nullable', 'integer'],
            'transport' => ['nullable', 'integer'],
            'delegation' => ['nullable', 'integer'],
            'accommodation' => ['nullable', 'integer'],
            'salary' => ['nullable', 'integer'],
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

        foreach ($formsValues as $key => $value) {
            if ($value === null) {
                $formsValues[$key] = 0;
            }
        }

        $this->replace($formsValues);
    }
}
