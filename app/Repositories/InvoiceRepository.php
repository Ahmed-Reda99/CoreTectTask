<?php

namespace App\Repositories;

use App\Dtos\CreateInvoiceDTO;
use App\Dtos\UpdateInvoiceDTO;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function __construct(
        protected Invoice $invoice
    ){}

    public function getAll($filters){
        $invoices = $this->invoice->with('payments');

        if(isset($filters['status']))
            $invoices->where('status', InvoiceStatus::{$filters['status']}->value);

        if(isset($filters['due_date']))
            $invoices->where('due_date', $filters['due_date']);

        return $invoices->get();
    }

    public function create(CreateInvoiceDTO $createInvoiceDTO, $taxAmount)
    {
        return $this->invoice->create([
            'contract_id' => $createInvoiceDTO->contract_id,
            // invoice_number set in created event inside Invoice.php
            'subtotal' => $createInvoiceDTO->subtotal,
            'tax_amount' => $taxAmount,
            'total' => $createInvoiceDTO->subtotal + $taxAmount,
            'due_date' => $createInvoiceDTO->due_date,
            'tenant_id' => $createInvoiceDTO->tenant_id,
        ]);
    }

    public function findById($id)
    {
        return $this->invoice->lockForUpdate()->find($id);
    }

    public function update(Invoice $invoice, UpdateInvoiceDTO $updateInvoiceDTO)
    {
        $invoice->update([
            'status' => $updateInvoiceDTO->status,
            'paid_at' => $updateInvoiceDTO->paid_at
        ]);
    }
}
