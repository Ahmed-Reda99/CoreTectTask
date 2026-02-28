<?php

namespace App\Repositories;

use App\Dtos\RecordPaymentDTO;

interface PaymentRepositoryInterface
{
    public function create(RecordPaymentDTO $recordPaymentDTO);
}
