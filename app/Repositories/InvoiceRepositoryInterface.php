<?php

namespace App\Repositories;

use App\Dtos\CreateInvoiceDTO;
use App\Dtos\UpdateInvoiceDTO;
use App\Models\Invoice;

interface InvoiceRepositoryInterface
{
    public function getAll($filters);
    public function create(CreateInvoiceDTO $createInvoiceDTO, $taxAmount);
    public function findById($id);
    public function update(Invoice $invoice, UpdateInvoiceDTO $updateInvoiceDTO);
}
