<?php

namespace App\Dtos;

use App\Http\Requests\StoreInvoiceRequest;

class CreateInvoiceDTO {
    public function __construct(
        public readonly int $contract_id,
        public readonly string $due_date,
        public readonly int $tenant_id,
        public readonly float $subtotal
    ) {}

    public static function fromRequest(StoreInvoiceRequest $request, $contract): self {
        return new self(
            contract_id: $contract->id,
            due_date: $request->validated('due_date'),
            tenant_id: $request->user()->tenant_id,
            subtotal: $request->validated('subtotal')
        );
    }
}
