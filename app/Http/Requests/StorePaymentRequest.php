<?php

namespace App\Http\Requests;

use App\Enums\InvoiceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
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
            // 'invoice_id' => ['bail', 'required', Rule::exists('invoices', 'id')->where(function($query){
            //     $query->where('status', InvoiceStatus::pending->value)->orWhere('status', InvoiceStatus::partially_paid->value);
            // })],
            'amount' => ['bail', 'required', 'numeric', 'gt:0'],
            'payment_method' => ['bail', 'required', 'in:cash,bank_transfer,credit_card'],
            'reference_number' => ['bail', 'required', 'string', 'max:255'],
        ];
    }
}
