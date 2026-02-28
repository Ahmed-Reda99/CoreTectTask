<?php

namespace App\Dtos;

use App\Http\Requests\StorePaymentRequest;

class RecordPaymentDTO {

    public function __construct(
        public readonly int $invoice_id,
        public readonly float $amount,
        public readonly string $payment_method,
        public readonly string $reference_number,
    ) {}

    public static function fromRequest(StorePaymentRequest $request, $invoice): self {
        return new self(
            invoice_id: $invoice->id,
            amount: $request->amount,
            payment_method: $request->payment_method,
            reference_number: $request->reference_number
        );
    }
}
