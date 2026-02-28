<?php

namespace App\Dtos;

class UpdateInvoiceDTO {
    public function __construct(
        public readonly int $status,
        public readonly string $paid_at
    ) {}

    public static function fromData($data): self {
        return new self(
            status: $data['status'],
            paid_at: $data['paid_at'],
        );
    }
}
