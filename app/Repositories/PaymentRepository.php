<?php

namespace App\Repositories;

use App\Dtos\RecordPaymentDTO;
use App\Models\Payment;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function __construct(
        protected Payment $payment
    ){}

    public function create(RecordPaymentDTO $recordPaymentDTO)
    {
        return $this->payment->create([
            'invoice_id' => $recordPaymentDTO->invoice_id,
            'amount' => $recordPaymentDTO->amount,
            'payment_method' => $recordPaymentDTO->payment_method,
            'reference_number' => $recordPaymentDTO->reference_number,
            'paid_at' => now(),
        ]);
    }
}
