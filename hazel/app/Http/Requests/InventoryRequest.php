<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use JetBrains\PhpStorm\ArrayShape;

class InventoryRequest extends FormRequest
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
     #[ArrayShape([
         'date' => "string[]",
         'name' => "string[]",
         'doc_number' => "string[]",
         'quantity' => "string[]",
         'value' => "string[]",
         'record_number' => "string[]",
         'description' => "string[]",
         'financial_book' => "array"
     ])] public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'name' => ['required', 'string'],
            'doc_number' => ['required', 'string'],
            'quantity' => ['required', 'integer'],
            'value' => ['required', 'numeric'],
            'record_number' => ['required', 'string'],
            'description' => ['required', 'string'],
            'financial_book' => ['required', 'integer', Rule::in([0, 1])], //bank or financial
        ];
    }
}
