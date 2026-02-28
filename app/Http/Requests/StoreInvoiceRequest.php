<?php

namespace App\Http\Requests;

use App\Enums\ContractStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'contract_id' => ['bail', 'required', Rule::exists('contracts', 'id')->where(column: 'status', ContractStatus::active->value)],
            'due_date' => ['bail', 'required', 'date_format:Y-m-d'],
            'subtotal' => ['bail', 'required', 'numeric', 'gt:0']
        ];
    }
}
