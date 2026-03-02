<?php

namespace App\Services;

use App\Dtos\CreateInvoiceDTO;
use App\Dtos\RecordPaymentDTO;
use App\Dtos\UpdateInvoiceDTO;
use App\Enums\ContractStatus;
use App\Enums\InvoiceStatus;
use App\Exceptions\ContractNotActiveException;
use App\Exceptions\InsufficientBalanceException;
use App\Exceptions\InvoiceNotPendingOrPartiallyPaidException;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Payment;
use App\Repositories\ContractRepositoryInterface;
use App\Repositories\InvoiceRepositoryInterface;
use App\Repositories\PaymentRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InvoiceService {
    public function __construct(
        private ContractRepositoryInterface $contractRepo,
        private InvoiceRepositoryInterface $invoiceRepo,
        private PaymentRepositoryInterface $paymentRepo,
        private TaxService $taxService,
    ){}

    public function getAll($filters): Collection
    {
        return $this->invoiceRepo->getAll($filters);
    }

    public function createInvoice(CreateInvoiceDTO $dto): Invoice | ContractNotActiveException
    {
        $contract = $this->contractRepo->findById($dto->contract_id);
        if($contract->status != ContractStatus::active->value)
            throw new ContractNotActiveException();

        $taxAmount = $this->taxService->calculateTotalTaxAmount($dto->subtotal);

        return $this->invoiceRepo->create($dto, $taxAmount);
    }

    public function recordPayment(RecordPaymentDTO $dto, Invoice $invoice): Payment | InvoiceNotPendingOrPartiallyPaidException | InsufficientBalanceException
    {
        DB::beginTransaction();

        try {
            // $invoice = $this->invoiceRepo->findById($dto->invoice_id);

            if(!in_array($invoice->status, [InvoiceStatus::pending->value, InvoiceStatus::partially_paid->value]))
                throw new InvoiceNotPendingOrPartiallyPaidException();

            if($dto->amount > $invoice->remaining_balance)
                throw new InsufficientBalanceException();

            $payment = $this->paymentRepo->create($dto);

            if($payment->amount == $invoice->total)
            {
                $updateDto = UpdateInvoiceDTO::fromData([
                    'status' => InvoiceStatus::paid->value,
                    'paid_at' => now()
                ]);
            }
            else
            {
                $updateDto = UpdateInvoiceDTO::fromData([
                    'status' => InvoiceStatus::partially_paid->value,
                    'paid_at' => now()
                ]);
            }
            $this->invoiceRepo->update($invoice, $updateDto);
            DB::commit();
            return $payment;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
